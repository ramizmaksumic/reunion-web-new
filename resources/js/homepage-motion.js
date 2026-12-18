// Set to false and rebuild to restore the full-grid trail.
const SYMBOL_ONLY = true;

const grid = document.querySelector('.home-hero .home-grid');
if (grid && !grid.hasAttribute('data-motion')) {
    grid.setAttribute('data-motion', '');
    initMotion(grid);
}

function initMotion(grid) {
    const hero = grid.closest('.home-hero');
    const pointer = matchMedia('(hover: hover) and (pointer: fine)');
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const pool = [];
    const symbol = grid.querySelector('svg');
    // Sample the existing SVG once so gaps stay empty even during interpolation.
    const pixels = new Set();
    if (SYMBOL_ONLY) {
        const paths = [...symbol.querySelectorAll('path')];
        for (let row = 0; row < 5; row++) {
            for (let col = 0; col < 5; col++) {
                const center = new DOMPoint(col + .5, row + .5);
                if (paths.some(path => path.isPointInFill(center))) pixels.add(col + ':' + row);
            }
        }
    }
    let visible = false;
    let frame = 0;
    let geometry;
    let pending;
    let previous;

    function measure() {
        const bounds = grid.getBoundingClientRect();
        // CSS places the SVG and every tile from this same snapped origin.
        const style = getComputedStyle(grid);
        const size = parseFloat(getComputedStyle(pool[0].cell).width);
        const box = SYMBOL_ONLY ? symbol.getBoundingClientRect() : null;
        const origin = box ? box.left - bounds.left : parseFloat(style.backgroundPositionX);
        const offsetY = box ? box.top - bounds.top : 0;
        return { size, origin, offsetY, left: bounds.left + scrollX, top: bounds.top + scrollY };
    }

    function light(col, row) {
        const { size, origin } = geometry;
        const x = origin + col * size;
        const y = geometry.offsetY + row * size;
        const key = col + ':' + row;
        if (SYMBOL_ONLY && !pixels.has(key)) return;
        // Prefer the same tile, then an idle slot, then the oldest fade.
        const slot = pool.find(item => item.key === key) ?? pool.find(item => !item.fade) ?? pool[0];
        pool.splice(pool.indexOf(slot), 1);
        pool.push(slot);
        slot.fade?.cancel();
        slot.key = key;
        slot.cell.style.transform = `translate(${x}px, ${y}px)`;
        const hold = 550;
        const duration = hold + 1050;
        const fade = slot.cell.animate([
            { opacity: 1 },
            { opacity: 1, offset: hold / duration, easing: 'ease-out' },
            { opacity: 0 },
        ], { duration });
        slot.fade = fade;
        fade.onfinish = () => {
            if (slot.fade !== fade) return;
            slot.cell.style.removeProperty('transform');
            slot.fade = slot.key = null;
            if (previous?.col === col && previous.row === row) previous = null;
        };
    }

    function paint() {
        frame = 0;
        geometry ??= measure();
        const { left, top, origin, size } = geometry;
        const col = Math.floor((pending.x - left - origin) / size);
        const row = Math.floor((pending.y - top - geometry.offsetY) / size);
        pending = null;
        if (SYMBOL_ONLY && !pixels.has(col + ':' + row)) {
            previous = null;
            return;
        }
        const start = previous ?? { col, row };
        const dx = col - start.col;
        const dy = row - start.row;
        if (previous && !dx && !dy) return;

        // Follow fast moves without allowing a single frame to fill the pool.
        const steps = Math.min(12, Math.max(1, Math.abs(dx), Math.abs(dy)));
        for (let i = 1; i <= steps; i++) {
            light(Math.round(start.col + dx * i / steps), Math.round(start.row + dy * i / steps));
        }
        previous = { col, row };
    }

    function move(event) {
        if (event.pointerType === 'touch') return;
        pending = { x: event.pageX, y: event.pageY };
        if (!frame) frame = requestAnimationFrame(paint);
    }

    function leave() {
        cancelAnimationFrame(frame);
        frame = 0;
        previous = pending = null;
    }

    function reset() {
        leave();
        geometry = null;
        for (const slot of pool) {
            slot.fade?.cancel();
            slot.cell.style.removeProperty('transform');
            slot.fade = slot.key = null;
        }
    }

    function sync() {
        const paused = !visible || document.hidden;
        hero.toggleAttribute('data-motion-paused', paused);
        if (paused || reduced.matches || !pointer.matches) {
            hero.removeEventListener('pointermove', move);
            reset();
            return;
        }
        if (!pool.length) {
            const fragment = document.createDocumentFragment();
            for (let i = 0; i < 48; i++) {
                const cell = document.createElement('span');
                cell.className = 'motion-cell';
                fragment.append(cell);
                pool.push({ cell });
            }
            grid.append(fragment);
        }
        hero.addEventListener('pointermove', move, { passive: true });
    }

    hero.addEventListener('pointerleave', leave);
    hero.addEventListener('pointercancel', leave);
    document.addEventListener('visibilitychange', sync);
    pointer.addEventListener('change', sync);
    reduced.addEventListener('change', () => {
        // Do not replay the entrance gradient when motion is re-enabled.
        if (reduced.matches) hero.setAttribute('data-motion-stopped', '');
        sync();
    });
    const resize = new ResizeObserver(reset);
    resize.observe(grid);
    const header = document.querySelector('.site-header');
    if (header) resize.observe(header);
    document.fonts.ready.then(reset);
    new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        sync();
    }).observe(hero);
}
