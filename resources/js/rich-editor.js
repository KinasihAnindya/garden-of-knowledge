function wrapSelection(textarea, prefix, suffix, placeholder) {
    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const value = textarea.value;
    const selected = value.slice(start, end);

    if (selected.startsWith(prefix) && selected.endsWith(suffix) && selected.length >= prefix.length + suffix.length) {
        const unwrapped = selected.slice(prefix.length, selected.length - suffix.length);
        textarea.setRangeText(unwrapped, start, end, 'select');
        textarea.focus();
        return;
    }

    const content = selected || placeholder;
    const replacement = `${prefix}${content}${suffix}`;
    textarea.setRangeText(replacement, start, end, 'select');
    textarea.setSelectionRange(start + prefix.length, start + prefix.length + content.length);
    textarea.focus();
}

function toggleLinePrefix(textarea, prefix) {
    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const value = textarea.value;

    const lineStart = value.lastIndexOf('\n', start - 1) + 1;
    let lineEnd = value.indexOf('\n', end);
    if (lineEnd === -1) lineEnd = value.length;

    const block = value.slice(lineStart, lineEnd);
    const lines = block.split('\n');
    const allHavePrefix = lines.every((line) => line.startsWith(prefix));

    const updated = lines
        .map((line) => {
            if (allHavePrefix) {
                return line.slice(prefix.length);
            }
            const stripped = line.replace(/^(#{1,3}\s+|-\s+|>\s+)/, '');
            return `${prefix}${stripped}`;
        })
        .join('\n');

    textarea.setRangeText(updated, lineStart, lineEnd, 'select');
    textarea.focus();
}

function escapeHtml(text) {
    return text
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');
}

function renderSimplePreview(markdown) {
    const blocks = markdown.trim().split(/\r?\n\r?\n+/);
    return blocks
        .map((block) => {
            const lines = block.split(/\r?\n/);
            if (lines.length === 1) {
                const line = lines[0];
                if (line.startsWith('### ')) return `<h3>${formatInline(line.slice(4))}</h3>`;
                if (line.startsWith('## ')) return `<h2>${formatInline(line.slice(3))}</h2>`;
                if (line.startsWith('# ')) return `<h1>${formatInline(line.slice(2))}</h1>`;
                if (line.startsWith('> ')) return `<blockquote><p>${formatInline(line.slice(2))}</p></blockquote>`;
            }
            if (lines.every((l) => l.startsWith('- '))) {
                const items = lines.map((l) => `<li>${formatInline(l.slice(2))}</li>`).join('');
                return `<ul>${items}</ul>`;
            }
            return `<p>${lines.map(formatInline).join('<br>')}</p>`;
        })
        .join('');
}

function formatInline(text) {
    return escapeHtml(text)
        .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
        .replace(/\*(.+?)\*/g, '<em>$1</em>');
}

function initRichEditor(textarea) {
    const container = document.createElement('div');
    container.className = 'flex flex-col overflow-hidden rounded-[8px] border border-border-strong bg-surface focus-within:border-brand';

    const toolbar = document.createElement('div');
    toolbar.className = 'flex flex-wrap items-center justify-between gap-2 border-b border-border-default bg-page px-3 py-2';

    const formatGroup = document.createElement('div');
    formatGroup.className = 'flex flex-wrap items-center gap-1.5';

    const buttons = [
        { label: 'H1', title: 'Judul Besar (# )', action: () => toggleLinePrefix(textarea, '# ') },
        { label: 'H2', title: 'Subjudul (## )', action: () => toggleLinePrefix(textarea, '## ') },
        { label: 'H3', title: 'Subjudul Kecil (### )', action: () => toggleLinePrefix(textarea, '### ') },
        { label: 'B', title: 'Tebal / Bold (**teks**)', className: 'font-bold', action: () => wrapSelection(textarea, '**', '**', 'teks tebal') },
        { label: 'I', title: 'Miring / Italic (*teks*)', className: 'italic', action: () => wrapSelection(textarea, '*', '*', 'teks miring') },
        { label: '• List', title: 'Daftar (- )', action: () => toggleLinePrefix(textarea, '- ') },
        { label: '❝ Kutipan', title: 'Kutipan (> )', action: () => toggleLinePrefix(textarea, '> ') },
    ];

    buttons.forEach(({ label, title, className, action }) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.textContent = label;
        btn.title = title;
        btn.className = `cursor-pointer rounded-[6px] border border-border-default bg-surface px-2.5 py-1 text-[12px] font-semibold text-text-primary transition-colors hover:border-brand hover:bg-brand-soft hover:text-brand ${className || ''}`;
        btn.addEventListener('click', action);
        formatGroup.appendChild(btn);
    });

    const previewToggle = document.createElement('button');
    previewToggle.type = 'button';
    previewToggle.textContent = 'Pratinjau';
    previewToggle.className = 'cursor-pointer rounded-full border border-border-strong bg-surface px-3 py-1 text-[12px] font-semibold text-brand transition-colors hover:bg-brand-soft';

    toolbar.append(formatGroup, previewToggle);

    const previewBox = document.createElement('div');
    previewBox.className = 'rich-content hidden min-h-[220px] p-4 bg-surface';

    textarea.parentNode.insertBefore(container, textarea);
    textarea.classList.remove('rounded-[8px]', 'border', 'border-border-strong', 'focus:border-brand');
    textarea.classList.add('w-full', 'border-0', 'focus:outline-none');

    container.append(toolbar, textarea, previewBox);

    let isPreview = false;
    previewToggle.addEventListener('click', () => {
        isPreview = !isPreview;
        if (isPreview) {
            previewBox.innerHTML = renderSimplePreview(textarea.value) || '<p class="text-text-secondary">Belum ada isi.</p>';
            textarea.classList.add('hidden');
            previewBox.classList.remove('hidden');
            formatGroup.classList.add('opacity-40', 'pointer-events-none');
            previewToggle.textContent = 'Kembali Edit';
        } else {
            previewBox.classList.add('hidden');
            textarea.classList.remove('hidden');
            formatGroup.classList.remove('opacity-40', 'pointer-events-none');
            previewToggle.textContent = 'Pratinjau';
            textarea.focus();
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('textarea[data-rich-editor]').forEach(initRichEditor);
});
