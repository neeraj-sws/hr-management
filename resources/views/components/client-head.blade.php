@props(['icon' => 'file', 'title' => '', 'subtitle' => ''])
{{-- Page header of the client portal pages (Timesheet, Invoices): icon box, title, one line, and the drawing on the right. --}}
<div class="cph">
    <style>
        .cph{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:22px;overflow:hidden;font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,sans-serif}
        .cph-t{display:flex;align-items:center;gap:18px;min-width:0}
        .cph-ico{width:64px;height:64px;border-radius:18px;background:var(--blue-soft);color:var(--navy);display:grid;place-items:center;flex:none}.cph-ico svg{width:32px;height:32px}
        .cph h1{margin:0;font-size:30px;font-weight:800;letter-spacing:-.02em;color:var(--navy);line-height:1.15}
        .cph p{margin:4px 0 0;color:var(--muted);font-size:15px}
        .cph-art{width:230px;height:110px;flex:none}
        @media (max-width:900px){.cph-art{display:none}.cph h1{font-size:24px}}
    </style>
    <div class="cph-t">
        <span class="cph-ico"><x-icon :name="$icon" /></span>
        <div><h1>{{ $title }}</h1><p>{{ $subtitle }}</p></div>
    </div>
    <svg class="cph-art" viewBox="0 0 230 110" fill="none" aria-hidden="true">
        <path d="M14 96c-6-26 0-46 14-58 4 16 2 34-14 58Z" fill="#cfdcf8"/><path d="M36 100c-2-22 6-38 22-46 0 16-6 32-22 46Z" fill="#dbe6fb"/>
        <path d="M216 96c6-26 0-46-14-58-4 16-2 34 14 58Z" fill="#cfdcf8"/><path d="M194 100c2-22-6-38-22-46 0 16 6 32 22 46Z" fill="#dbe6fb"/>
        <rect x="52" y="20" width="118" height="70" rx="6" fill="#dfe8fb" transform="rotate(-6 111 55)"/>
        <rect x="46" y="12" width="104" height="72" rx="6" fill="#fff" stroke="#c4d3f3" transform="rotate(-6 98 48)"/>
        <text x="82" y="34" font-size="9" font-weight="800" fill="#3461d1" transform="rotate(-6 98 48)" font-family="Inter,Arial,sans-serif">INVOICE</text>
        <g transform="rotate(-6 98 48)" stroke="#c4d3f3" stroke-width="3" stroke-linecap="round"><path d="M62 46h60M62 56h48M62 66h56"/></g>
        <circle cx="150" cy="74" r="16" fill="#3461d1"/><path d="m142 74 6 6 11-12" stroke="#fff" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M60 94h124l8 8H52z" fill="#3461d1"/><rect x="66" y="82" width="112" height="12" rx="3" fill="#2a4fb0"/>
    </svg>
</div>
