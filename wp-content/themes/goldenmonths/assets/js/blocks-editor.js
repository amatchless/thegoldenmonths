/* The Golden Months: editor side panel for every section.
   Each section's fields come from inc/block-defs.php (window.gmBlocks).
   No build step: plain wp.element.createElement. */
(function (wp) {
	'use strict';

	if (!wp || !wp.blocks || !window.gmBlocks) { return; }

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var useState = wp.element.useState;
	var useEffect = wp.element.useEffect;
	var C = wp.components;
	var BE = wp.blockEditor;
	var SSR = wp.serverSideRender;
	var apiFetch = wp.apiFetch;
	var cfg = window.gmBlocks;

	/* Shared lookups (fetched once) */
	var cache = {};
	function useLookup(kind) {
		var paths = {
			product: '/wc/store/v1/products?per_page=100&orderby=title&order=asc',
			product_cat: '/wc/store/v1/products/categories?per_page=100',
			post_cat: '/wp/v2/categories?per_page=100&_fields=id,name'
		};
		var s = useState(cache[kind] || null), data = s[0], set = s[1];
		useEffect(function () {
			if (cache[kind] || (kind !== 'post_cat' && !cfg.hasShop)) { return; }
			cache[kind] = [];
			apiFetch({ path: paths[kind] }).then(function (r) {
				cache[kind] = (r || []).map(function (x) { return { id: x.id, name: decode(x.name) }; });
				set(cache[kind]);
			}).catch(function () { cache[kind] = []; set([]); });
		}, []);
		return data || cache[kind] || [];
	}
	function decode(s) { var t = document.createElement('textarea'); t.innerHTML = s || ''; return t.value; }

	function imageUrl(img) {
		if (!img) { return ''; }
		var u = img.url || '';
		return u.indexOf('theme:') === 0 ? cfg.themeUrl + u.slice(6) : u;
	}

	/* One field */
	function Field(props) {
		var f = props.field, value = props.value, onChange = props.onChange;
		var label = f.label;
		switch (f.type) {
			case 'textarea':
				return el(C.TextareaControl, { label: label, value: value || '', rows: 4, onChange: onChange });
			case 'html':
				return el(C.TextareaControl, { label: label, help: 'Links and bold allowed: <a href="/help/">text</a>, <strong>text</strong>', value: value || '', rows: 6, onChange: onChange });
			case 'url':
				return el(C.TextControl, { label: label, value: value || '', help: 'A page on this site: start with / (e.g. /gift-a-mother/). Another site: the full link.', onChange: onChange });
			case 'toggle':
				return el(C.ToggleControl, { label: label, checked: !!value, onChange: onChange });
			case 'number':
				return el(C.TextControl, { label: label, type: 'number', value: value === undefined || value === null ? '' : value, onChange: function (v) { onChange(v === '' ? 0 : Number(v)); } });
			case 'select':
				return el(C.SelectControl, { label: label, value: value || '', options: f.options, onChange: onChange });
			case 'image':
				return el(ImageField, { label: label, value: value, onChange: onChange });
			case 'video':
				return el(VideoField, { label: label, value: value, onChange: onChange });
			case 'product':
			case 'product_cat':
			case 'post_cat':
				return el(LookupSelect, { kind: f.type, label: label, value: value, onChange: onChange });
			case 'products':
				return el(ProductsPicker, { label: label, value: value || [], onChange: onChange });
			case 'repeater':
				return el(Repeater, { field: f, value: value || [], onChange: onChange });
			default:
				return el(C.TextControl, { label: label, value: value || '', onChange: onChange });
		}
	}

	function ImageField(p) {
		var v = p.value || {};
		var src = v.id && v.preview ? v.preview : imageUrl(v);
		return el('div', { className: 'gm-field gm-image' },
			el('p', { className: 'gm-label' }, p.label),
			src ? el('img', { src: src, alt: '', style: { width: '100%', maxHeight: 160, objectFit: 'cover', borderRadius: 8, marginBottom: 8 } }) : null,
			el(BE.MediaUploadCheck, null,
				el(BE.MediaUpload, {
					onSelect: function (m) {
						var prev = m.sizes && (m.sizes.medium || m.sizes.thumbnail) ? (m.sizes.medium || m.sizes.thumbnail).url : m.url;
						p.onChange({ id: m.id, url: m.url, alt: m.alt || '', preview: prev });
					},
					allowedTypes: ['image'],
					value: v.id || undefined,
					render: function (o) {
						return el('div', { style: { display: 'flex', gap: 8 } },
							el(C.Button, { variant: 'secondary', onClick: o.open }, src ? 'Replace photo' : 'Choose photo'),
							src ? el(C.Button, { variant: 'link', isDestructive: true, onClick: function () { p.onChange({}); } }, 'Remove') : null
						);
					}
				})
			),
			src ? el(C.TextControl, { label: 'Describe the photo (for screen readers and Google)', value: v.alt || '', onChange: function (a) { p.onChange(Object.assign({}, v, { alt: a })); } }) : null
		);
	}

	function VideoField(p) {
		return el('div', { className: 'gm-field' },
			el('p', { className: 'gm-label' }, p.label),
			p.value ? el('p', { style: { wordBreak: 'break-all', fontSize: 12 } }, p.value) : null,
			el(BE.MediaUploadCheck, null,
				el(BE.MediaUpload, {
					onSelect: function (m) { p.onChange(m.url); },
					allowedTypes: ['video'],
					render: function (o) {
						return el('div', { style: { display: 'flex', gap: 8 } },
							el(C.Button, { variant: 'secondary', onClick: o.open }, p.value ? 'Replace video' : 'Choose video'),
							p.value ? el(C.Button, { variant: 'link', isDestructive: true, onClick: function () { p.onChange(''); } }, 'Remove') : null
						);
					}
				})
			)
		);
	}

	function LookupSelect(p) {
		var list = useLookup(p.kind);
		var none = p.kind === 'product' ? '— No product —' : '— Choose —';
		return el(C.SelectControl, {
			label: p.label,
			value: String(p.value || 0),
			options: [{ value: '0', label: none }].concat(list.map(function (x) { return { value: String(x.id), label: x.name }; })),
			onChange: function (v) { p.onChange(parseInt(v, 10) || 0); }
		});
	}

	function ProductsPicker(p) {
		var list = useLookup('product');
		var chosen = (p.value || []).map(Number);
		return el('div', { className: 'gm-field' },
			el('p', { className: 'gm-label' }, p.label),
			list.length ? null : el('p', { className: 'gm-help' }, 'Loading products…'),
			list.map(function (x) {
				return el(C.CheckboxControl, {
					key: x.id, label: x.name, checked: chosen.indexOf(x.id) !== -1,
					onChange: function (on) {
						var next = chosen.filter(function (i) { return i !== x.id; });
						if (on) { next.push(x.id); }
						p.onChange(next);
					}
				});
			})
		);
	}

	function blankRow(fields) {
		var row = {};
		fields.forEach(function (f) { row[f.key] = f.type === 'repeater' ? [] : (f.default === undefined ? '' : f.default); });
		return row;
	}

	function rowTitle(row, field, i) {
		var keys = ['title', 'q', 'heading', 'label', 'name'];
		for (var k = 0; k < keys.length; k++) { if (row[keys[k]]) { return row[keys[k]]; } }
		return field.item + ' ' + (i + 1);
	}

	function Repeater(p) {
		var f = p.field, rows = p.value || [];
		function update(i, key, v) {
			var next = rows.map(function (r, j) { return j === i ? Object.assign({}, r, (function () { var o = {}; o[key] = v; return o; })()) : r; });
			p.onChange(next);
		}
		function move(i, d) {
			var j = i + d;
			if (j < 0 || j >= rows.length) { return; }
			var next = rows.slice(); var t = next[i]; next[i] = next[j]; next[j] = t;
			p.onChange(next);
		}
		return el('div', { className: 'gm-repeater' },
			el('p', { className: 'gm-label' }, f.label),
			rows.map(function (row, i) {
				return el(C.PanelBody, { key: i, title: rowTitle(row, f, i), initialOpen: false, className: 'gm-row' },
					f.fields.map(function (sub) {
						return el(Field, { key: sub.key, field: sub, value: row[sub.key], onChange: function (v) { update(i, sub.key, v); } });
					}),
					el('div', { style: { display: 'flex', gap: 8, flexWrap: 'wrap', marginTop: 8 } },
						el(C.Button, { variant: 'secondary', size: 'small', disabled: i === 0, onClick: function () { move(i, -1); } }, 'Move up'),
						el(C.Button, { variant: 'secondary', size: 'small', disabled: i === rows.length - 1, onClick: function () { move(i, 1); } }, 'Move down'),
						el(C.Button, { variant: 'secondary', size: 'small', onClick: function () { var n = rows.slice(); n.splice(i + 1, 0, JSON.parse(JSON.stringify(row))); p.onChange(n); } }, 'Duplicate'),
						el(C.Button, { variant: 'link', isDestructive: true, onClick: function () { if (window.confirm('Remove this ' + f.item.toLowerCase() + '?')) { p.onChange(rows.filter(function (r, j) { return j !== i; })); } } }, 'Remove')
					)
				);
			}),
			el(C.Button, { variant: 'primary', style: { marginTop: 8 }, onClick: function () { p.onChange(rows.concat([blankRow(f.fields)])); } }, 'Add ' + f.item.toLowerCase())
		);
	}

	/* Group top-level fields into panels so long sections stay tidy */
	function groupFields(fields) {
		var groups = [{ title: 'Content', fields: [] }];
		fields.forEach(function (f) {
			if (f.type === 'repeater') { groups.push({ title: f.label, fields: [f], open: true }); return; }
			if (/^(background|anchor|align|layout|size|shape|breadcrumbs|filters|hide_kits|exclude_kits)$/.test(f.key)) {
				var g = groups.filter(function (x) { return x.title === 'Layout'; })[0];
				if (!g) { g = { title: 'Layout', fields: [] }; groups.push(g); }
				g.fields.push(f);
				return;
			}
			groups[0].fields.push(f);
		});
		return groups.filter(function (g) { return g.fields.length; });
	}

	var style = document.createElement('style');
	style.textContent = '.gm-label{font-size:11px;font-weight:500;text-transform:uppercase;margin:0 0 8px;color:#1e1e1e}.gm-field{margin-bottom:16px}.gm-help{font-size:12px;color:#757575}.gm-repeater .gm-row{border:1px solid #e0e0e0;margin-bottom:8px;border-radius:4px}.gm-preview{pointer-events:none}.gm-preview .components-placeholder{min-height:80px}';
	document.head.appendChild(style);

	cfg.blocks.forEach(function (b) {
		var attributes = {};
		b.fields.forEach(function (f) {
			var t = { text: 'string', textarea: 'string', html: 'string', url: 'string', video: 'string', select: 'string', toggle: 'boolean', number: 'number', product: 'number', product_cat: 'number', post_cat: 'number', products: 'array', image: 'object', repeater: 'array' }[f.type] || 'string';
			attributes[f.key] = { type: t, default: f.default };
		});

		wp.blocks.registerBlockType(b.name, {
			apiVersion: 3,
			title: b.title,
			description: b.description,
			category: 'golden-months',
			icon: b.icon,
			attributes: attributes,
			supports: { html: false, align: false, customClassName: false },
			example: {},
			edit: function (props) {
				var blockProps = BE.useBlockProps({ className: 'gm-preview' });
				var groups = groupFields(b.fields);
				return el(Fragment, null,
					el(BE.InspectorControls, null,
						groups.map(function (g, gi) {
							return el(C.PanelBody, { key: g.title, title: g.title, initialOpen: gi === 0 || !!g.open },
								g.fields.map(function (f) {
									return el(Field, {
										key: f.key, field: f, value: props.attributes[f.key],
										onChange: function (v) { var o = {}; o[f.key] = v; props.setAttributes(o); }
									});
								})
							);
						})
					),
					el('div', blockProps,
						el(SSR, {
							block: b.name,
							attributes: props.attributes,
							httpMethod: 'POST',
							LoadingResponsePlaceholder: function (lp) { return el('div', { style: { opacity: 0.6 } }, lp.children); }
						})
					)
				);
			},
			save: function () { return null; }
		});
	});
}(window.wp));
