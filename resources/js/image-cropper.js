const ASPECT_PRESETS = [
    { label: '16:9', value: 16 / 9 },
    { label: '4:3', value: 4 / 3 },
    { label: '1:1', value: 1 },
    { label: '21:9', value: 21 / 9 },
];

function parseAspect(raw) {
    if (!raw) return 16 / 9;
    const parts = raw.split(':').map(Number);
    if (parts.length === 2 && parts[0] > 0 && parts[1] > 0) {
        return parts[0] / parts[1];
    }
    return 16 / 9;
}

function clamp(val, min, max) {
    return Math.min(Math.max(val, min), max);
}

function initImageCropper(input) {
    const form = input.closest('form');
    if (!form) return;

    const defaultAspect = parseAspect(input.dataset.cropAspect || '16:9');
    const maxWidth = Number(input.dataset.cropMaxWidth || 1200);
    const existingSrc = input.dataset.cropExisting || '';

    let currentImg = null;
    let currentFileName = 'cropped-image';
    let currentAspect = defaultAspect;
    let zoom = 1;
    let offsetX = 0;
    let offsetY = 0;
    let isDragging = false;
    let dragStartX = 0;
    let dragStartY = 0;
    let dragOriginX = 0;
    let dragOriginY = 0;
    let activeObjectUrl = null;
    let isCroppingReady = false;

    const wrapper = document.createElement('div');
    wrapper.className = 'mt-3 hidden flex-col gap-3 rounded-[10px] border border-border-strong bg-surface p-4';

    const header = document.createElement('div');
    header.className = 'flex flex-wrap items-center justify-between gap-2';

    const title = document.createElement('p');
    title.className = 'text-[13px] font-semibold text-text-primary';
    title.textContent = 'Atur & Crop Gambar (geser foto untuk memposisikan)';

    const aspectGroup = document.createElement('div');
    aspectGroup.className = 'flex flex-wrap items-center gap-1.5';

    const aspectButtons = ASPECT_PRESETS.map((preset) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.textContent = preset.label;
        btn.className = 'cursor-pointer rounded-full border px-2.5 py-1 text-[11px] font-semibold transition-colors';
        btn.addEventListener('click', () => {
            currentAspect = preset.value;
            offsetX = 0;
            offsetY = 0;
            updateAspectButtons();
            updateViewportAspect();
            renderImage();
        });
        aspectGroup.appendChild(btn);
        return { btn, value: preset.value };
    });

    header.append(title, aspectGroup);

    const viewport = document.createElement('div');
    viewport.className = 'relative mx-auto w-full max-w-[520px] overflow-hidden rounded-[8px] border border-border-strong bg-neutral-900 select-none touch-none cursor-grab active:cursor-grabbing';

    const previewImg = document.createElement('img');
    previewImg.alt = 'Pratinjau crop';
    previewImg.draggable = false;
    previewImg.className = 'pointer-events-none absolute left-1/2 top-1/2 max-w-none';

    const gridOverlay = document.createElement('div');
    gridOverlay.className = 'pointer-events-none absolute inset-0 grid grid-cols-3 grid-rows-3';
    for (let i = 0; i < 9; i++) {
        const cell = document.createElement('div');
        cell.className = 'border border-white/25';
        gridOverlay.appendChild(cell);
    }

    viewport.append(previewImg, gridOverlay);

    const controls = document.createElement('div');
    controls.className = 'flex flex-wrap items-center justify-between gap-3';

    const zoomWrap = document.createElement('label');
    zoomWrap.className = 'flex flex-1 min-w-[180px] items-center gap-2.5 text-[12px] font-semibold text-text-secondary';

    const zoomLabel = document.createElement('span');
    zoomLabel.className = 'w-[68px] shrink-0';
    zoomLabel.textContent = 'Zoom: 1.0x';

    const zoomSlider = document.createElement('input');
    zoomSlider.type = 'range';
    zoomSlider.min = '1';
    zoomSlider.max = '3';
    zoomSlider.step = '0.05';
    zoomSlider.value = '1';
    zoomSlider.className = 'w-full cursor-pointer accent-brand';

    zoomWrap.append(zoomLabel, zoomSlider);

    const actionGroup = document.createElement('div');
    actionGroup.className = 'flex items-center gap-2';

    const resetBtn = document.createElement('button');
    resetBtn.type = 'button';
    resetBtn.textContent = 'Reset Posisi';
    resetBtn.className = 'cursor-pointer rounded-full border border-border-strong px-3.5 py-1.5 text-[12px] font-semibold text-brand hover:bg-brand-soft';

    const cancelBtn = document.createElement('button');
    cancelBtn.type = 'button';
    cancelBtn.textContent = 'Tutup Crop';
    cancelBtn.className = 'cursor-pointer rounded-full border border-border-default px-3.5 py-1.5 text-[12px] font-semibold text-text-secondary hover:bg-page';

    actionGroup.append(resetBtn, cancelBtn);
    controls.append(zoomWrap, actionGroup);
    wrapper.append(header, viewport, controls);

    input.insertAdjacentElement('afterend', wrapper);

    if (existingSrc && existingSrc.startsWith('data:image/')) {
        const existingCropBtn = document.createElement('button');
        existingCropBtn.type = 'button';
        existingCropBtn.textContent = 'Crop foto saat ini';
        existingCropBtn.className = 'mt-1.5 inline-flex w-fit cursor-pointer items-center rounded-full border border-border-strong bg-surface px-3.5 py-1.5 text-[12px] font-semibold text-brand hover:bg-brand-soft';
        existingCropBtn.addEventListener('click', () => {
            loadImageFromSrc(existingSrc, 'cropped-photo');
        });
        input.insertAdjacentElement('afterend', existingCropBtn);
    }

    function updateAspectButtons() {
        aspectButtons.forEach(({ btn, value }) => {
            const active = Math.abs(value - currentAspect) < 0.01;
            btn.className = active
                ? 'cursor-pointer rounded-full border border-brand bg-brand px-2.5 py-1 text-[11px] font-semibold text-white'
                : 'cursor-pointer rounded-full border border-border-strong bg-surface px-2.5 py-1 text-[11px] font-semibold text-text-secondary hover:bg-brand-soft';
        });
    }

    function updateViewportAspect() {
        viewport.style.aspectRatio = String(currentAspect);
    }

    function getMetrics() {
        const vw = viewport.clientWidth || 400;
        const vh = viewport.clientHeight || Math.round(vw / currentAspect);
        const baseScale = Math.max(vw / currentImg.naturalWidth, vh / currentImg.naturalHeight);
        const scale = baseScale * zoom;
        const dispW = currentImg.naturalWidth * scale;
        const dispH = currentImg.naturalHeight * scale;
        const maxOffsetX = Math.max(0, (dispW - vw) / 2);
        const maxOffsetY = Math.max(0, (dispH - vh) / 2);
        return { vw, vh, scale, dispW, dispH, maxOffsetX, maxOffsetY };
    }

    function renderImage() {
        if (!currentImg) return;
        const { dispW, dispH, maxOffsetX, maxOffsetY } = getMetrics();
        offsetX = clamp(offsetX, -maxOffsetX, maxOffsetX);
        offsetY = clamp(offsetY, -maxOffsetY, maxOffsetY);

        previewImg.style.width = `${dispW}px`;
        previewImg.style.height = `${dispH}px`;
        previewImg.style.transform = `translate(calc(-50% + ${offsetX}px), calc(-50% + ${offsetY}px))`;
        zoomLabel.textContent = `Zoom: ${zoom.toFixed(1)}x`;
    }

    function loadImageFromSrc(src, baseName) {
        const img = new Image();
        img.onload = () => {
            currentImg = img;
            currentFileName = baseName;
            currentAspect = defaultAspect;
            zoom = 1;
            offsetX = 0;
            offsetY = 0;
            zoomSlider.value = '1';
            previewImg.src = src;
            isCroppingReady = true;
            wrapper.classList.remove('hidden');
            wrapper.classList.add('flex');
            updateAspectButtons();
            updateViewportAspect();
            requestAnimationFrame(renderImage);
        };
        img.src = src;
    }

    function clearCropper() {
        isCroppingReady = false;
        currentImg = null;
        wrapper.classList.add('hidden');
        wrapper.classList.remove('flex');
        if (activeObjectUrl) {
            URL.revokeObjectURL(activeObjectUrl);
            activeObjectUrl = null;
        }
    }

    input.addEventListener('change', () => {
        const file = input.files && input.files[0];
        if (!file || file.type === 'image/svg+xml' || !file.type.startsWith('image/')) {
            clearCropper();
            return;
        }
        if (activeObjectUrl) {
            URL.revokeObjectURL(activeObjectUrl);
        }
        activeObjectUrl = URL.createObjectURL(file);
        const baseName = file.name.replace(/\.[^.]+$/, '') || 'cropped-image';
        loadImageFromSrc(activeObjectUrl, baseName);
    });

    zoomSlider.addEventListener('input', () => {
        zoom = parseFloat(zoomSlider.value) || 1;
        renderImage();
    });

    resetBtn.addEventListener('click', () => {
        zoom = 1;
        offsetX = 0;
        offsetY = 0;
        zoomSlider.value = '1';
        renderImage();
    });

    cancelBtn.addEventListener('click', () => {
        clearCropper();
    });

    viewport.addEventListener('pointerdown', (e) => {
        if (!currentImg) return;
        isDragging = true;
        dragStartX = e.clientX;
        dragStartY = e.clientY;
        dragOriginX = offsetX;
        dragOriginY = offsetY;
        viewport.setPointerCapture(e.pointerId);
    });

    viewport.addEventListener('pointermove', (e) => {
        if (!isDragging || !currentImg) return;
        offsetX = dragOriginX + (e.clientX - dragStartX);
        offsetY = dragOriginY + (e.clientY - dragStartY);
        renderImage();
    });

    const stopDrag = () => {
        isDragging = false;
    };
    viewport.addEventListener('pointerup', stopDrag);
    viewport.addEventListener('pointercancel', stopDrag);

    window.addEventListener('resize', () => {
        if (isCroppingReady) renderImage();
    });

    let submittingCropped = false;
    form.addEventListener('submit', (e) => {
        if (submittingCropped || !isCroppingReady || !currentImg) {
            return;
        }

        e.preventDefault();

        const { vw, vh, scale } = getMetrics();
        const srcX = currentImg.naturalWidth / 2 - (vw / 2 + offsetX) / scale;
        const srcY = currentImg.naturalHeight / 2 - (vh / 2 + offsetY) / scale;
        const srcW = vw / scale;
        const srcH = vh / scale;

        const outW = Math.min(maxWidth, Math.max(1, Math.round(srcW)));
        const outH = Math.max(1, Math.round(outW * (vh / vw)));

        const canvas = document.createElement('canvas');
        canvas.width = outW;
        canvas.height = outH;

        const ctx = canvas.getContext('2d');
        if (!ctx) {
            submittingCropped = true;
            form.submit();
            return;
        }

        ctx.drawImage(currentImg, srcX, srcY, srcW, srcH, 0, 0, outW, outH);

        const exportBlob = (mime) =>
            new Promise((resolve) => {
                canvas.toBlob((blob) => resolve(blob), mime, 0.86);
            });

        (async () => {
            let blob = await exportBlob('image/webp');
            let ext = 'webp';
            if (!blob) {
                blob = await exportBlob('image/jpeg');
                ext = 'jpg';
            }
            if (blob) {
                const croppedFile = new File([blob], `${currentFileName}.${ext}`, {
                    type: blob.type,
                });
                const dt = new DataTransfer();
                dt.items.add(croppedFile);
                input.files = dt.files;
            }
            submittingCropped = true;
            form.submit();
        })();
    });
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('input[type="file"][data-image-cropper]').forEach(initImageCropper);
});
