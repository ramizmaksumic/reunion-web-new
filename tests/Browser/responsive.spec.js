import { test, expect, reject } from './analytics-helpers.js';

const paths = ('/ /usluge /izrada-web-stranica /izrada-web-shopa /izrada-web-aplikacija /odrzavanje-web-stranica /digitalni-marketing /seo-optimizacija /google-ads /vodjenje-drustvenih-mreza /branding /pr-komunikacija /foto-video /team-building /b4b /portfolio /portfolio?page=2 /portfolio/single/browser-project /portfolio/single/long-project /novosti /novosti/browser-post /novosti/long-post /o-nama /kontakt /zatrazi-ponudu /politika-privatnosti /politika-kolacica /team/irma-kajan /team/maher-al-osta /team/ramiz-maksumic /login /register /forgot-password /reset-password/local').split(' ');
const dir = 'docs/redesign/homepage/screenshots/phase-02c-2';
test('public responsive matrix', async ({page}, info) => {
    test.setTimeout(480000);
    const mobile = info.project.name === 'mobile';
    await page.route('**/storage/fixture.jpg', r => r.fulfill({path:'public/images/services/web-design-intro.webp'}));
    for (const path of paths) {
        const response = await page.goto(path);
        expect.soft(response.status(), path).toBe(200);
        if (!response.ok()) continue;
        if (path === '/') {
            await page.waitForFunction(() => Boolean(window.ReunionConsent));
            await reject(page);
        }
        for (const width of mobile ? [320,360,390,430,768,1024] : [1280,1440,1920]) {
            await page.setViewportSize({width,height:width < 768 ? 844 : 1000});
            const result = await page.evaluate(async () => {
                document.body.offsetWidth;
                await document.fonts.ready;
                await new Promise(resolve => requestAnimationFrame(() => requestAnimationFrame(resolve)));
                const viewport = document.documentElement.clientWidth;
                const excess = document.documentElement.scrollWidth - viewport;
                const issues = [];
                for (const number of document.querySelectorAll('.service-line > span:first-child')) {
                    const range = document.createRange();
                    range.selectNodeContents(number);
                    if (range.getClientRects().length !== 1) issues.push('Wrapped service number '+number.textContent);
                }
                for (const el of document.querySelectorAll('body *:not(.sr-only)')) {
                    const b = el.getBoundingClientRect();
                    if (el.closest('.overflow-x-auto, [aria-hidden=true]:has(#inquiry-website)')) continue;
                    if (!b.width || !el.clientWidth || !(el instanceof HTMLElement)) continue;
                    if (b.right > viewport + 1 || b.left < -1 || el.scrollWidth > el.clientWidth + 1 && getComputedStyle(el).overflowX === 'visible') {
                        issues.push(el.tagName+'.'+el.className.slice(0,45)+' '+Math.round(b.right)+'/'+el.scrollWidth);
                    }
                }
                return {excess, issues:issues.slice(-10)};
            });
            if (result.issues.length || result.excess) console.log(path,width,JSON.stringify(result));
            expect.soft(result, path+' '+width).toEqual({excess:0, issues:[]});
            if (process.env.AUDIT_SHOTS) {
                const shot = {scale:'css', animations:'disabled'};
                if (width === 320 || width === 768 && (path.startsWith('/team/') || path.startsWith('/portfolio')) || path === '/' && [390,768,1440].includes(width)) {
                    await page.evaluate(async () => {
                        await Promise.all([...document.images].map(img => {
                            img.loading = 'eager';
                            return img.decode().catch(() => {});
                        }));
                    });
                    const name = path.slice(1).replaceAll(/[/?=]/g,'-') || 'homepage';
                    await page.screenshot({...shot, fullPage:true,path:'storage/'+process.env.AUDIT_SHOTS+'-'+name+'-'+width+'.png'});
                }
                if (path === '/' && [320,390,768,1024,1440].includes(width)) {
                    await page.locator('.site-footer').screenshot({...shot,path:dir+'/footer-'+width+'.png'});
                    await page.evaluate(() => scrollTo(0,0));
                }
            }
        }
    }
});

test('gallery keyboard and pointer controls', async ({page}) => {
    await page.route('**/storage/fixture.jpg', r => r.fulfill({path:'public/images/services/web-design-intro.webp'}));
    for (const path of ['/foto-video','/portfolio/single/long-project']) {
        await page.goto(path);
        await page.waitForFunction(() => Boolean(window.ReunionConsent));
        if (path === '/foto-video') await reject(page);
        const thumb = page.getByRole('button',{name:'Uvećaj sliku 1'});
        await thumb.press('Enter');
        const viewer = page.getByRole('dialog',{name:'Pregled slike'});
        await expect(viewer).toBeVisible();
        await viewer.locator('img').evaluate(img => img.decode());
        await page.keyboard.press('Escape');
        await expect(thumb).toBeFocused();
        await thumb.click();
        await viewer.getByRole('button').click();
        await expect(viewer).toBeHidden();
    }
});

test.describe('native navigation', () => {
    test.use({javaScriptEnabled:false});
    test('portfolio pagination and footer destinations', async ({page}) => {
        await page.route('**/storage/fixture.jpg', r => r.fulfill({path:'public/images/services/web-design-intro.webp'}));
        await page.goto('/portfolio');
        const pagination = page.locator('nav[aria-label="Pagination Navigation"] > div').nth(page.viewportSize().width < 640 ? 0 : 1);
        await pagination.locator('a[href="/portfolio?page=2"]').first().click();
        await expect(page).toHaveURL(/portfolio\?page=2$/);
        await pagination.locator('a[href="/portfolio"]').first().click();
        await expect(page).toHaveURL(/\/portfolio$/);
        await page.locator('.footer-columns nav a').first().click();
        await expect(page).toHaveURL(/\/izrada-web-stranica$/);
        await page.locator('.footer-legal a').first().click();
        await expect(page).toHaveURL(/\/politika-privatnosti$/);
    });
});

test('footer hover and keyboard contrast and menu breakpoint', async ({page}) => {
    await page.goto('/');
    await page.waitForFunction(() => Boolean(window.ReunionConsent));
    await reject(page);
    await page.setViewportSize({width:1024,height:900});
    const toggle = page.locator('[aria-controls="site-menu"]');
    await toggle.click();
    await expect(toggle).toHaveAttribute('aria-expanded','true');
    await page.setViewportSize({width:1280,height:900});
    await expect(toggle).toHaveAttribute('aria-expanded','false');
    await page.setViewportSize({width:320,height:844});
    await expect(page.locator('#site-menu')).toBeHidden();
    const link = page.locator('.footer-columns nav a').first();
    await link.focus();
    await page.keyboard.press('Tab');
    await page.keyboard.press('Shift+Tab');
    await expect(link).toHaveCSS('outline-style','solid');
    await expect(link).toHaveCSS('color','rgb(169, 154, 255)');
    if (await page.evaluate(() => matchMedia('(hover:hover)').matches)) {
        await page.keyboard.press('Tab');
        await link.hover();
        await expect(link).toHaveCSS('color','rgb(169, 154, 255)');
    }
});