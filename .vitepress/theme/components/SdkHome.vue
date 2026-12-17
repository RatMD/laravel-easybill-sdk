<template>
    <div class="sdk-home">
        <Section variant="ink" class="hero">
            <div class="intro">
                <div>
                    <Eyebrow>Laravel easybill SDK · v{{ theme.rat.version }}</Eyebrow>
                    <h1>
                        <span class="easybill">easybill</span> for<br />
                        <span class="laravel">Laravel</span><b>.</b>
                    </h1>
                    <p class="lead">Find customers, create invoices and download PDFs or electronic invoices from your Laravel application.</p>
                    <div class="actions">
                        <Button :href="withBase('/guide/start.html')">Get started <IconArrowRight :size="19" /></Button>
                        <Button variant="outline" :href="withBase('/reference/overview.html')">API reference</Button>
                    </div>
                    <div class="install-command">
                        <button class="install" type="button" @click="copy" aria-label="Copy Composer install command">
                            <span aria-hidden="true">$</span><code>{{ command }}</code>
                            <IconCheck v-if="copied" :size="18" /><IconCopy v-else :size="18" />
                        </button>
                        <span role="status">
                            <Transition name="copy-tip">
                                <span v-if="status" class="copy-tooltip">{{ status }}</span>
                            </Transition>
                        </span>
                    </div>
                </div>

                <div class="demo">
                    <svg viewBox="0 0 500 350" class="invoice" aria-hidden="true">
                        <defs>
                            <pattern id="dots" width="18" height="18" patternUnits="userSpaceOnUse">
                                <circle cx="2" cy="2" r="1" fill="#627071" />
                            </pattern>
                        </defs>
                        <rect width="500" height="350" fill="url(#dots)" opacity=".55" />
                        <path d="M25 219Q31 41 221 160T470 86" fill="none" stroke="#f9e520" stroke-width="2" stroke-dasharray="6 6" />
                        <g transform="translate(137 47) rotate(-8 116 130)">
                            <rect x="14" y="12" width="232" height="260" rx="8" fill="#51bee9" />
                            <rect width="232" height="260" rx="8" fill="#faf9ef" />
                            <g fill="#202628" font-family="monospace">
                                <text x="24" y="44" font-size="22" font-weight="bold">INVOICE</text>
                                <text x="24" y="67" font-size="13">INV-0042</text>
                                <path d="M24 88H208M24 178H208" stroke="#202628" />
                                <path d="M24 110H130M162 110H208M24 133H106M162 133H208M24 156H118M162 156H208" stroke="#bac8c9" stroke-width="7" />
                                <text x="24" y="217" font-size="14">TOTAL</text>
                                <text x="208" y="217" text-anchor="end" font-size="20" font-weight="bold">€ 119.00</text>
                            </g>
                        </g>
                        <circle cx="368" cy="64" r="39" fill="#f9e520" />
                        <path d="M349 65l13 13 24-28" stroke="#202628" fill="none" stroke-width="7" />
                        <path d="M74 81h22m-11 -11v22m330 156h22m-11 -11v22" stroke="#f74b31" stroke-width="4" />
                    </svg>
                </div>
            </div>
        </Section>

        <Section edge-top class="guides">
            <Eyebrow>Developer guides</Eyebrow>
            <h2>Working with easybill<span>.</span></h2>
            <div class="topics">
                <Card v-for="item in guides" :key="item.href" shadow="hover">
                    <CardIcon><component :is="item.icon" :size="32" :stroke-width="1.6" /></CardIcon>
                    <CardHeader>
                        <CardTitle as="h3">{{ item.title }}</CardTitle>
                        <CardDescription>{{ item.text }}</CardDescription>
                    </CardHeader>
                    <CardFooter>
                        <Button :href="withBase(item.href)" size="sm" colour="var(--accent-readable)" soft>
                            {{ item.action }}
                        </Button>
                    </CardFooter>
                </Card>
            </div>
            <div class="updates">
                <strong>SDK v{{ theme.rat.version }}</strong>
                <TextLink :href="withBase('/changelog/overview.html')">Changelog</TextLink>
                <TextLink :href="withBase('/guide/testing.html')">Offline tests</TextLink>
                <TextLink href="https://www.easybill.de/api/">easybill REST API</TextLink>
            </div>
        </Section>

        <CallToAction>
            <CallToActionContent class="invitation">
                <CallToActionTitle>Explore the API.</CallToActionTitle>
                <CallToActionDescription>Look up all 116 operations by resource, HTTP path or PHP method.</CallToActionDescription>
            </CallToActionContent>
            <div class="actions">
                <Button :href="withBase('/reference/overview.html')" variant="dark">Browse resources <IconArrowRight :size="19" /></Button>
            </div>
        </CallToAction>
    </div>
</template>

<script setup lang="ts">
import { onUnmounted, ref } from 'vue';
import { useData, withBase } from 'vitepress';
import type { RatThemeConfig } from '@rat.md/vitepress-theme/config';
import { Button, Eyebrow, Section } from '@rat.md/fur';
import { Card, CardDescription, CardFooter, CardHeader, CardIcon, CardTitle } from '@rat.md/fur/card';
import { TextLink } from '@rat.md/fur/text-link';
import { CallToAction, CallToActionContent, CallToActionDescription, CallToActionTitle } from '@rat.md/fur/call-to-action';
import { IconArrowRight, IconKey, IconUsers, IconFileInvoice, IconCheck, IconCopy } from '@tabler/icons-vue';

const { theme } = useData<RatThemeConfig>();
const command = 'composer require ' + theme.value.rat.packageName;
const copied = ref(false);
const status = ref('');
let timer: ReturnType<typeof setTimeout>;

async function copy() {
    try {
        await navigator.clipboard.writeText(command);
        copied.value = true;
        status.value = 'Command copied';
    } catch {
        copied.value = false;
        status.value = 'Select the command to copy it manually.';
    }

    clearTimeout(timer);
    timer = setTimeout(() => {
        copied.value = false;
        status.value = '';
    }, copied.value ? 2000 : 4000);
}

onUnmounted(() => clearTimeout(timer));

const guides = [
    { icon: IconKey, action: 'Configure the SDK', title: 'Connect an account', href: '/guide/configuration.html',
      text: 'Choose an authentication method and set the request limit for your plan.' },
    { icon: IconUsers, action: 'Explore query helpers', title: 'Find a customer', href: '/guide/queries.html',
      text: 'Search by name, filter a customer list and work with Laravel pagination.' },
    { icon: IconFileInvoice, action: 'Follow the invoice guide', title: 'Create an invoice', href: '/guide/invoices.html',
      text: 'Review a draft, finalize it and download the invoice in the requested format.' },
];
</script>

<style scoped>
.hero { background: var(--rat-ink); color: #f5f7f5; }
.intro {
    display: grid;
    grid-template-columns: 1.1fr 1fr;
    align-items: center;
    gap: 6%;
    padding: 70px 0 144px;
}
.hero .eyebrow { color: #ccd5d2; }
h1, .guides h2 { font-weight: 850; letter-spacing: -.055em; line-height: 1.04; }
h1 {
    font-size: clamp(50px, 5.4vw, 78px);
    line-height: 1.07;
    letter-spacing: -.065em;
    margin: 24px 0 25px;
}
.easybill { color: #51bee9; }
.laravel, h2 span { color: var(--color-primary); }
h1 b, .install span { color: var(--color-secondary); }
.lead { font-size: 18px; line-height: 1.65; color: #c6d0cc; max-width: 485px; margin: 24px 0 30px; }
.actions, .install, .updates { display: flex; align-items: center; gap: 12px; }
.actions { flex-wrap: wrap; flex-shrink: 0; }
.install-command { position: relative; width: fit-content; max-width: 100%; margin-top: 24px; }
.install {
    color: #e6ece9;
    font: 14px var(--vp-font-family-mono);
    cursor: pointer;
    text-align: left;
    max-width: 100%;
}
.install code { user-select: all; overflow-wrap: anywhere; }
.install svg { flex-shrink: 0; color: #b7c4c0; }
.install:hover svg { color: var(--color-secondary); }
.copy-tooltip {
    position: absolute;
    bottom: calc(100% + 9px);
    right: -4px;
    z-index: 1;
    width: max-content;
    max-width: 100%;
    padding: 6px 10px;
    background: #101214;
    color: white;
    box-shadow: 0 2px 8px #0003;
    font-size: 13px;
    line-height: 1.4;
    pointer-events: none;
}
@media (prefers-reduced-motion: no-preference) {
    .copy-tip-enter-active { transition: opacity 160ms ease-out, translate 160ms ease-out; }
    .copy-tip-leave-active { transition: opacity 120ms ease-in, translate 120ms ease-in; }
    .copy-tip-enter-from, .copy-tip-leave-to { opacity: 0; translate: 0 5px; }
}
.copy-tooltip::after {
    content: '';
    position: absolute;
    top: 100%;
    right: 8px;
    border: 5px solid transparent;
    border-top-color: #101214;
}
.demo { min-width: 0; max-width: 550px; }
.invoice { display: block; width: 100%; }
.guides { padding: 48px 0 36px; }
.guides h2 { font-size: clamp(36px, 4vw, 62px); }
.topics { display: grid; grid-template-columns: repeat(3, 1fr); margin: 48px 0 36px; gap: 36px; }
.updates { border-top: 1px solid var(--vp-c-divider); padding: 24px 0; flex-wrap: wrap; gap: 12px 26px; font-size: 15px; }
.invitation { color: white; }

/* Let the footer edge overlap the invitation on this page only. */
:global(.Layout:has(.sdk-home) > .VPFooter) { margin-top: 0; }

@media (min-width: 1600px) {
    .intro { padding-top: 100px; }
}
@media (max-width: 1100px) {
    h1 { font-size: 58px; }
}
@media (max-width: 920px) {
    .intro, .topics { grid-template-columns: 1fr; gap: 20px; }
    .intro { padding: 62px 0 110px; }
    .demo { width: 100%; margin-inline: auto; }
    .topics { margin: 28px 0; }
}
@media (max-width: 600px) {
    h1 { font-size: 48px; }
}
@media (max-width: 540px) {
    .install { font-size: 12px; gap: 8px; }
    .lead { font-size: 16px; }
    .updates { flex-direction: column; align-items: start; }
}
</style>
