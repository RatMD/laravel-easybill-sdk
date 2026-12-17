import { defineConfig, type HeadConfig } from 'vitepress';
import { createRatConfig } from '@rat.md/vitepress-theme/config';
import composer from '../composer.json' with { type: 'json' };
import resources from './resources.json' with { type: 'json' };

const base = process.env.DOCS_BASE || '/laravel-easybill-sdk/';
const canonical = new URL(process.env.DOCS_CANONICAL || process.env.DOCS_SITE_URL || 'https://docs.rat.md/laravel-easybill-sdk/');
const pages = (section: string, entries: Record<string, string>) =>
    Object.entries(entries).map(([slug, text]) => ({ text, link: '/' + section + '/' + slug + '.html' }));

const analytics: HeadConfig[] = process.env.NODE_ENV === 'production' ? [
    ['script', {
        defer: 'defer',
        src: 'https://sys.pytes.net/script.js',
        'data-website-id': '4919e1a6-ff21-4f34-b878-014aa91fad01',
        'data-domains': 'docs.rat.md,ratmd.github.io',
    }],
] : [];

const theme = createRatConfig({
    project: 'laravel-easybill-sdk',
    title: 'Laravel easybill SDK',
    packageName: composer.name,
    version: composer.version,
    description: 'Manage customers, invoices and payments with the easybill REST API in Laravel.',
    base,
    selector: {
        label: 'easybill SDK',
        mark: '/',
        footerLinks: [{ label: 'All projects', href: 'https://rat.md/projects' }],
    },
    projects: [
        { id: 'laravel-easybill-sdk', label: 'Laravel easybill SDK', description: 'Manage customers, invoices and payments.', href: '/' },
        { id: 'laravel-ebay-sdk', label: 'Laravel eBay SDK', description: 'Integrate eBay REST and Trading APIs with Laravel.', href: '/laravel-ebay-sdk/' },
        { id: 'laravel-translatable', label: 'Laravel Translatable', description: 'Translate Eloquent models using a shared translations table.', href: '/laravel-translatable/' },
    ],
    // The theme injects the global catalog and a root link on subpaths.
    // Keep the configured Laravel menu without disabling version discovery.
    vitePlugins: [{
        name: 'laravel-project-menu',
        enforce: 'pre',
        transform(source, id) {
            if (!id.endsWith('/@rat.md/vitepress-theme/theme/components/DocsHeader.vue')) return;
            return source
                // Sibling sites share an origin, but each has its own VitePress router and base.
                .replace('withBase(project.href)', 'project.href')
                .replace('<SiteHeaderSelector v-if="selector" v-bind="selector" />',
                    '<div class="vp-raw contents"><SiteHeaderSelector v-if="selector" v-bind="selector" /></div>')
                .replace(/void fetch\('\/projects\.json'\)[\s\S]*?\.catch\(\(\) => \{\}\);/, '')
                .replace(/^ +\.\.\.\(root !== .*'All documentation'.*$/m, '');
        },
    }],
    navigation: [
        { label: 'Guide', href: '/guide/start.html', activeMatch: '/guide/' },
        { label: 'Reference', href: '/reference/overview.html', activeMatch: '/reference/' },
        { label: 'Changelog', href: '/changelog/overview.html', activeMatch: '/changelog/' },
    ],
    socials: [
        { label: 'Laravel easybill SDK on Packagist', image: '/brand-laravel.svg', colour: '#ff2d20', href: 'https://packagist.org/packages/' + composer.name },
        { label: 'RatMD on GitHub', icon: 'github', colour: '#0969da', href: 'https://github.com/RatMD' },
    ],
    sidebar: {
        '/guide': [
            { text: 'Guide', items: pages('guide', {
                start: 'Getting started', configuration: 'Configuration', usage: 'Using resources',
                queries: 'Query helpers', errors: 'Errors and rate limits', testing: 'Offline testing',
            }) },
            { text: 'Cookbook', items: pages('guide', { invoices: 'Issue an invoice', files: 'Work with files', webhooks: 'Receive webhooks' }) },
        ],
        '/reference': [
            { text: 'Reference', items: pages('reference', { overview: 'All resources', client: 'Client and events', enums: 'Enums' }) },
            ...Object.entries(resources).map(([text, entries]) => ({
                text, collapsed: false,
                items: entries.map(({ text, slug }) => ({ text, link: '/reference/resources/' + slug + '.html' })),
            })),
        ],
        '/changelog': [{ text: 'Changelog', items: pages('changelog', { overview: 'SDK changes' }) }],
    },
});

theme.themeConfig!.rat.footer.socials = theme.themeConfig!.rat.socials;
theme.themeConfig!.rat.footer.note = 'This independent SDK is not affiliated with or endorsed by easybill GmbH.';

export default defineConfig({
    ...theme,
    head: [...(theme.head ?? []), ...analytics],
    cleanUrls: false,
    srcDir: 'docs',
    sitemap: {
        hostname: canonical.origin,
        transformItems: items => items.map(item => ({ ...item, url: new URL(item.url, canonical).href })),
    },
    transformHead({ page, pageData, siteData }): HeadConfig[] {
        if (page === '404.md' || base.endsWith('/~next/')) return [['meta', { name: 'robots', content: 'noindex' }]];
        const url = new URL(page.replace(/(^|\/)index\.md$/, '$1').replace(/\.md$/, '.html'), canonical).href;
        const title = pageData.title && pageData.title !== siteData.title
            ? `${pageData.title} | ${siteData.title}`
            : siteData.title;
        const description = pageData.description || siteData.description;
        const image = new URL('social/laravel-easybill-sdk-', canonical).href;
        const alt = `${siteData.title} — ${composer.name}`;
        return [
            ['link', { rel: 'canonical', href: url }],
            ['meta', { property: 'og:type', content: 'website' }],
            ['meta', { property: 'og:site_name', content: siteData.title }],
            ['meta', { property: 'og:title', content: title }],
            ['meta', { property: 'og:description', content: description }],
            ['meta', { property: 'og:url', content: url }],
            ['meta', { property: 'og:image', content: `${image}og-1200x630.jpg` }],
            ['meta', { property: 'og:image:type', content: 'image/jpeg' }],
            ['meta', { property: 'og:image:width', content: '1200' }],
            ['meta', { property: 'og:image:height', content: '630' }],
            ['meta', { property: 'og:image:alt', content: alt }],
            ['meta', { name: 'twitter:card', content: 'summary_large_image' }],
            ['meta', { name: 'twitter:title', content: title }],
            ['meta', { name: 'twitter:description', content: description }],
            ['meta', { name: 'twitter:image', content: `${image}twitter-1200x600.jpg` }],
            ['meta', { name: 'twitter:image:alt', content: alt }],
        ];
    },
    transformPageData(page) {
        const section = page.relativePath.split('/')[0];
        page.frontmatter.pageHeader ??= {
            eyebrow: section === 'guide' ? 'Guide' : section === 'changelog' ? 'Changelog' : 'Reference',
        };
    },
});
