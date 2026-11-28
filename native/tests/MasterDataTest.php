<?php
use Arsip\Core\{Auth, Csrf, Request, Response, Router};
use Arsip\Models\MasterSection;
use PHPUnit\Framework\TestCase;

final class MasterDataTest extends TestCase
{
    private PDO $db;
    private Router $router;

    protected function setUp(): void
    {
        $_SESSION = ['user_id'=>1];
        $this->db = new PDO('sqlite::memory:',options:[PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
        foreach ([
            'PRAGMA foreign_keys=ON',
            'CREATE TABLE roles(id INTEGER PRIMARY KEY,name TEXT)',
            'CREATE TABLE units(id INTEGER PRIMARY KEY,code TEXT UNIQUE,name TEXT,parent_id INTEGER REFERENCES units)',
            'CREATE TABLE retention_schedules(id INTEGER PRIMARY KEY,name TEXT,active_years INTEGER,inactive_years INTEGER,final_disposition TEXT,notes TEXT)',
            'CREATE TABLE classifications(id INTEGER PRIMARY KEY,name TEXT,code TEXT UNIQUE,parent_id INTEGER REFERENCES classifications,retention_schedule_id INTEGER REFERENCES retention_schedules)',
            'CREATE TABLE users(id INTEGER PRIMARY KEY,role_id INTEGER REFERENCES roles,unit_id INTEGER REFERENCES units,email TEXT UNIQUE,name TEXT,password_hash TEXT,is_active INTEGER)',
            'CREATE TABLE audit_logs(user_id INTEGER REFERENCES users,action TEXT,ip_address TEXT,metadata TEXT)',
            "INSERT INTO roles VALUES (1,'super_admin'),(2,'staf'),(3,'pimpinan')",
            "INSERT INTO units VALUES (1,'ORG','Instansi',NULL)",
            "INSERT INTO users VALUES (1,1,1,'admin@example.test','Admin','x',1),(2,2,1,'staf@example.test','Staf','x',1),(3,3,1,'pimpinan@example.test','Pimpinan','x',1)",
        ] as $sql) {
            $this->db->prepare($sql)->execute();
        }
        $auth = new Auth(fn ()=>$this->db);
        $this->router = new Router($auth);
        $register = require dirname(__DIR__).'/config/master-routes.php';
        $register($this->router,$auth);
    }

    private function visit(string $method,string $url,array $data = []): Response
    {
        if ($method === 'POST') {
            $data += ['_token'=>Csrf::token()];
        }
        return $this->router->dispatch(new Request($method,$url,$data,'127.0.0.1'));
    }

    public function testCrudHierarchyAndForeignKeys(): void
    {
        $unit = '/direktori-unit';
        $retention = '/jadwal-retensi';
        $classification = '/referensi-klasifikasi';
        $schedule = ['name'=>'Surat','active_years'=>'0','inactive_years'=>'4','final_disposition'=>'musnah'];
        $branch = ['name'=>'Administrasi','code'=>'ADM','retention_schedule_id'=>'1'];
        self::assertSame(303,$this->visit('POST',$unit,['name'=>'Bagian','code'=>'BG','parent_id'=>'1'])->status);
        self::assertSame(422,$this->visit('POST',$unit.'/1/ubah',['name'=>'Instansi','code'=>'ORG','parent_id'=>'2'])->status);
        self::assertSame(422,$this->visit('POST',$unit.'/1/hapus')->status);
        self::assertSame(303,$this->visit('POST',$unit.'/2/ubah',['name'=>'Umum','code'=>'UM','parent_id'=>'1'])->status);
        self::assertSame(422,$this->visit('POST',$retention,['active_years'=>'-1']+$schedule)->status);
        self::assertSame(303,$this->visit('POST',$retention,$schedule)->status);
        self::assertSame(303,$this->visit('POST',$retention.'/1/ubah',['active_years'=>'2']+$schedule)->status);
        self::assertSame(303,$this->visit('POST',$classification,$branch)->status);
        self::assertSame(303,$this->visit('POST',$classification,['code'=>'ADM.1','parent_id'=>'1']+$branch)->status);
        self::assertSame(422,$this->visit('POST',$classification.'/1/ubah',['parent_id'=>'2']+$branch)->status);
        self::assertSame(422,$this->visit('POST',$retention.'/1/hapus')->status);
        $tree = $this->visit('GET',$classification);
        self::assertSame(2,substr_count($tree->body,'class="tree"'));
        self::assertStringContainsString('Retensi · Surat',$tree->body);
        self::assertSame(303,$this->visit('POST',$classification.'/2/ubah',['name'=>'Berkas','code'=>'X'])->status);
        foreach ([$classification.'/2',$classification.'/1',$retention.'/1',$unit.'/2'] as $url) {
            self::assertSame(303,$this->visit('POST',$url.'/hapus')->status);
            self::assertSame(404,$this->visit('GET',$url.'/ubah')->status);
        }
        $audit = $this->db->prepare('SELECT COUNT(*) FROM audit_logs');
        $audit->execute();
        self::assertSame(11,(int)$audit->fetchColumn());
    }

    public function testAccountAssignmentEditingAndProtection(): void
    {
        $url = '/pengguna';
        $data = ['name'=>'Baru','email'=>'baru@example.test','unit_id'=>'1','role_id'=>'2','is_active'=>'1',
            'password'=>'contoh-kata-sandi','password_confirmation'=>'contoh-kata-sandi'];
        self::assertSame(303,$this->visit('POST',$url,$data)->status);
        self::assertSame(422,$this->visit('POST',$url,$data)->status);
        self::assertSame(422,$this->visit('POST',$url.'/1/ubah',$data)->status);
        self::assertSame(422,$this->visit('POST',$url.'/1/hapus')->status);
        $read = $this->db->prepare('SELECT * FROM users WHERE id=4');
        $read->execute();
        $hash = $read->fetch()['password_hash'];
        self::assertTrue(password_verify($data['password'],$hash));
        unset($data['password'],$data['password_confirmation']);
        self::assertSame(303,$this->visit('POST',$url.'/4/ubah',['role_id'=>'3','is_active'=>'0']+$data)->status);
        $read->execute();
        $row = $read->fetch();
        self::assertSame($hash,$row['password_hash']);
        self::assertSame(0,(int)$row['is_active']);
        self::assertSame(3,(int)$row['role_id']);
        self::assertSame(303,$this->visit('POST',$url.'/4/hapus')->status);
    }

    public function testFormsAndAllRoutesRequireAdmin(): void
    {
        foreach (MasterSection::cases() as $section) {
            $url = $section->menu()['href'];
            $_SESSION['user_id'] = 1;
            foreach ([$url,$url.'/tambah'] as $path) {
                $page = $this->visit('GET',$path);
                self::assertSame(200,$page->status);
                self::assertStringContainsString('class="card',$page->body);
            }
            self::assertSame(403,$this->visit('POST',$url,['_token'=>'invalid'])->status);
            foreach ([2,3] as $user) {
                $_SESSION['user_id'] = $user;
                foreach ([['GET',$url],['GET',$url.'/tambah'],['POST',$url],['GET',$url.'/1/ubah'],['POST',$url.'/1/ubah'],['POST',$url.'/1/hapus']] as [$method,$path]) {
                    self::assertSame(403,$this->visit($method,$path)->status);
                }
            }
        }
    }
}
