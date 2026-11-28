<?php

namespace App\Http\Controllers;

use App\Http\Requests\{ArchiveRequest, ArchiveSearchRequest};
use App\Models\{Archive, Classification, Tag, Unit};
use App\Services\{ArchiveSearch, ArchiveWriter};
use Illuminate\Http\Request;

class ArchiveController
{
    public function index(ArchiveSearchRequest $request, ArchiveSearch $search)
    {
        $filters = array_filter($request->safe()->except('page'), fn ($value) => $value !== null);
        $user = $request->user();
        $archives = $search->query($user, $filters)->with('classification', 'unit')
            ->orderByDesc('archive_date')->orderByDesc('id')->paginate(20)->appends($filters);
        return view('archives.index', [
            'archives' => $archives, 'filters' => $filters,
            'classifications' => Classification::orderBy('code')->get(),
            'units' => Unit::orderBy('name')->pluck('name', 'id'),
            'tags' => Tag::whereHas('archives', fn ($query) => $query->visibleTo($user))->orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function create()
    {
        return $this->form(new Archive(['archive_type' => 'digital', 'confidentiality' => 'internal', 'unit_id' => auth()->user()->unit_id]));
    }

    public function edit(Archive $archive)
    {
        $archive->recordActivity('view', auth()->user(), ['source' => 'edit']);
        return $this->form($archive->load('currentFile'));
    }

    private function form(Archive $archive)
    {
        return view('archives.form', [
            'archive' => $archive, 'classifications' => Classification::orderBy('code')->get(),
            'units' => auth()->user()->can('assignUnit', Archive::class) ? Unit::orderBy('code')->get() : collect(),
        ]);
    }

    public function store(ArchiveRequest $request, ArchiveWriter $writer)
    {
        return $this->save($request, $writer, null);
    }

    public function update(ArchiveRequest $request, Archive $archive, ArchiveWriter $writer)
    {
        return $this->save($request, $writer, $archive);
    }

    private function save(ArchiveRequest $request, ArchiveWriter $writer, ?Archive $archive)
    {
        $saved = $writer->save($archive, $request->safe()->except('file'), $request->file('file'), $request->user());
        if (!$request->user()->can('view', $saved)) {
            return to_route('archives.index')->with('status', 'Arsip berhasil disimpan. Kerahasiaan baru membatasi akses Anda.');
        }
        return to_route('archives.show', $saved)->with('status', 'Arsip berhasil disimpan.');
    }

    public function show(Request $request, Archive $archive)
    {
        $archive->recordActivity('view', $request->user(), ['source' => 'detail']);
        $history = $archive->auditLogs()->whereIn('action', ['create', 'update', 'delete', 'disposition', 'retention', 'loan'])->with('user')->orderByDesc('id')->paginate(20);
        $versions = $archive->files()->with('uploader')->orderByDesc('version_no')->paginate(10, ['*'], 'versions');
        return view('archives.show', ['versions' => $versions, 'archive' => $archive->load('creator', 'classification', 'unit', 'currentFile.uploader'), 'history' => $history]);
    }

    public function destroy(Request $request, Archive $archive, ArchiveWriter $writer)
    {
        $writer->delete($archive, $request->user());
        return to_route('archives.index')->with('status', 'Arsip berhasil dihapus.');
    }
}
