/* PHPQuest — renderowanie treści lekcji (bloki z serwera) */

import { t } from './i18n.js';

import { icon } from './icons.js';
import { escapeHtml } from './util.js';

const CALLOUT_ICONS = {
    tip: 'lightbulb',
    warning: 'alert',
    success: 'checkCircle',
    info: 'info',
};

function codeBlock(block) {
    return `
        <div class="code-block">
            <div class="code-block-head">
                <span class="dots" aria-hidden="true"><i></i><i></i><i></i></span>
                <span class="code-caption">${escapeHtml(block.caption || t("Przykład PHP", "PHP example"))}</span>
                <button class="copy-code" type="button" data-copy="self" aria-label="${t("Kopiuj kod", "Copy code")}">${icon('copy')} ${t("Kopiuj", "Copy")}</button>
            </div>
            <pre><code>${block.html || escapeHtml(block.code || '')}</code></pre>
        </div>`;
}

function listBlock(block) {
    const tag = block.ordered ? 'ol' : 'ul';
    return `<${tag}>${(block.items || []).map((item) => `<li>${item}</li>`).join('')}</${tag}>`;
}

function calloutBlock(block) {
    const variant = ['warning', 'success', 'tip', 'info'].includes(block.variant) ? block.variant : 'tip';
    return `
        <div class="callout variant-${variant}">
            ${icon(CALLOUT_ICONS[variant] || 'info')}
            <div class="callout-body">
                ${block.title ? `<div class="callout-title">${escapeHtml(block.title)}</div>` : ''}
                <div class="callout-text">${block.html || ''}</div>
            </div>
        </div>`;
}

function tableBlock(block) {
    return `
        <div style="overflow-x:auto">
            <table class="data-table">
                <thead><tr>${(block.headers || []).map((head) => `<th>${escapeHtml(head)}</th>`).join('')}</tr></thead>
                <tbody>${(block.rows || []).map((row) => `<tr>${row.map((cell) => `<td>${cell}</td>`).join('')}</tr>`).join('')}</tbody>
            </table>
        </div>`;
}

export function renderContent(blocks) {
    if (!Array.isArray(blocks)) return '';
    return blocks.map((block) => {
        switch (block.type) {
            case 'p':
                return `<p>${block.html || ''}</p>`;
            case 'heading':
                return `<h2>${escapeHtml(block.text || '')}</h2>`;
            case 'code':
                return codeBlock(block);
            case 'list':
                return listBlock(block);
            case 'callout':
                return calloutBlock(block);
            case 'table':
                return tableBlock(block);
            default:
                return block.html ? `<p>${block.html}</p>` : '';
        }
    }).join('');
}

export function renderObjectives(objectives, lesson) {
    if (!Array.isArray(objectives) || objectives.length === 0) return '';
    return `
        <div class="objectives-card">
            <div class="objectives-head">${icon('target')} ${t("Czego się nauczysz", "What you will learn")}</div>
            <ul class="objectives-list">
                ${objectives.map((objective) => `<li>${icon('check')} <span>${escapeHtml(objective)}</span></li>`).join('')}
            </ul>
        </div>`;
}
