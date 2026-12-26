<script @if (\Illuminate\Support\Facades\Vite::cspNonce()) nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}" @endif>
(() => {
    if (window.RuveloTranslations && window.RuveloTranslations.check) return;
    // The same messages as Placeholders, in the app's language.
    const MESSAGES = {{ \Illuminate\Support\Js::from(collect(['missing', 'adds', 'plural_count', 'plural_extra', 'ranges', 'ranges_none', 'missing_tag', 'adds_tag'])->mapWithKeys(fn ($key) => [$key => __('translations::ui.warning_'.$key)])) }};
    const say = (key, values = {}) => MESSAGES[key].replace(/:([a-z]+)/g, (match, name) => name in values ? values[name] : match);
    // The same rules as Ruvelo\Translations\Support\Placeholders; keep them in step.
    const COLON = /(?<![\p{L}\p{N}_:]):([A-Za-z][A-Za-z0-9_]*)/gu;
    const BRACES = /\{\s*([A-Za-z_][A-Za-z0-9_.]*)\s*\}/g;
    const RANGE = /^\s*(\{\s*\d+\s*\}|\[\s*[\d*]+\s*,\s*[\d*]+\s*\])/;
    const TAG = /<([a-zA-Z][a-zA-Z0-9-]*)\b[^>]*>/g;

    const placeholders = text => {
        const found = new Map();
        const body = text.split('|').map(form => form.replace(RANGE, '')).join('\n');
        for (const m of body.matchAll(COLON)) { const k = ':' + m[1].toLowerCase(); if (!found.has(k)) found.set(k, ':' + m[1]); }
        for (const m of body.matchAll(BRACES)) { const k = '{' + m[1].toLowerCase() + '}'; if (!found.has(k)) found.set(k, '{' + m[1] + '}'); }
        return found;
    };
    const ranges = forms => forms.map(form => (form.match(RANGE) || [])[1]).filter(Boolean).map(r => r.replace(/\s+/g, ''));
    const tags = text => {
        const counts = {};
        for (const m of text.matchAll(TAG)) { const t = m[1].toLowerCase(); counts[t] = (counts[t] || 0) + 1; }
        return counts;
    };
    const check = (source, value) => {
        const warnings = [];
        if (source == null || !value || !value.trim()) return warnings;
        const expected = placeholders(source), actual = placeholders(value);
        for (const [k, spelling] of expected) if (!actual.has(k)) warnings.push(say('missing', { placeholder: spelling }));
        for (const [k, spelling] of actual) if (!expected.has(k)) warnings.push(say('adds', { placeholder: spelling }));
        const sourceForms = source.split('|'), forms = value.split('|');
        if (sourceForms.length > 1 && forms.length === 1) {
            warnings.push(say('plural_count', { count: sourceForms.length }));
        } else if (sourceForms.length === 1 && forms.length > 1) {
            warnings.push(say('plural_extra'));
        } else if (sourceForms.length > 1) {
            const a = ranges(sourceForms), b = ranges(forms);
            if (a.length && a.join(' ') !== b.join(' ')) {
                warnings.push(b.length ? say('ranges', { source: a.join(' '), ranges: b.join(' ') }) : say('ranges_none', { source: a.join(' ') }));
            }
        }
        const sourceTags = tags(source), valueTags = tags(value);
        for (const t of Object.keys(sourceTags).sort()) if (!(t in valueTags)) warnings.push(say('missing_tag', { tag: t }));
        for (const t of Object.keys(valueTags).sort()) if (!(t in sourceTags)) warnings.push(say('adds_tag', { tag: t }));
        return warnings;
    };
    window.RuveloTranslations = Object.assign(window.RuveloTranslations || {}, { check });
})();
</script>
