<svg class="icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    <?php switch ($name):
        case 'dashboard': ?><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><?php break;
        case 'folder': ?><path d="M3 7V5a1 1 0 0 1 1-1h5l2 3h9a1 1 0 0 1 1 1v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Zm0 3h18"/><?php break;
        case 'accounts': ?><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2m1-15a3 3 0 0 1 0 6m2 3a5 5 0 0 1 3 5"/><?php break;
        case 'organization': case 'workspace': case 'overview': ?><path d="M4 21V6l9-3v18m0-12h7v12M2 21h20M7 9h2m-2 4h2m-2 4h2m8-4h1m-1 4h1"/><?php break;
        case 'classification': ?><rect x="9" y="3" width="6" height="5" rx="1"/><rect x="2" y="16" width="6" height="5" rx="1"/><rect x="16" y="16" width="6" height="5" rx="1"/><path d="M12 8v4M5 16v-4h14v4"/><?php break;
        case 'retention': ?><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18m-13 5h5"/><?php break;
        case 'logout': ?><path d="M10 4H5v16h5m-1-8h12m-4-4 4 4-4 4"/><?php break;
        case 'arrow': ?><path d="M4 12h15m-6-6 6 6-6 6"/><?php break;
        case 'plus': ?><path d="M12 5v14M5 12h14"/><?php break;
        case 'menu': ?><path d="M3 6h18M3 12h18M3 18h18"/><?php break;
        case 'loans': case 'disposition': case 'reports': case 'audit': case 'file': ?><path d="M6 3h8l4 4v14H6zM14 3v5h4M9 12h6m-6 4h5"/><?php break;
        case 'eye': ?><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="2.5"/><?php break;
        case 'bell': ?><path d="M18 8a6 6 0 1 0-12 0c0 5-1 7-3 9h18c-2-2-3-4-3-9ZM9 20a3 3 0 0 0 6 0"/><?php break;
    endswitch; ?>
</svg>
