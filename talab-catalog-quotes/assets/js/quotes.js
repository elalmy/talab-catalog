(function () {
	'use strict';

	if (typeof window.tcqConfig === 'undefined') {
		return;
	}

	var cfg = window.tcqConfig;
	var LIST_KEY = 'tcq_quote_list_v1';
	var VEHICLE_KEY = 'tcq_vehicle_v1';
	var lastFocused = null;

	function loadList() {
		try {
			var raw = window.localStorage.getItem(LIST_KEY);
			var parsed = raw ? JSON.parse(raw) : [];
			return Array.isArray(parsed) ? parsed : [];
		} catch (e) {
			return [];
		}
	}

	function saveList(list) {
		try {
			window.localStorage.setItem(LIST_KEY, JSON.stringify(list));
		} catch (e) {
			// Ignore storage quota errors cleanly.
		}
	}

	function loadVehicle() {
		try {
			return window.localStorage.getItem(VEHICLE_KEY) || '';
		} catch (e) {
			return '';
		}
	}

	function saveVehicle(val) {
		try {
			window.localStorage.setItem(VEHICLE_KEY, val || '');
		} catch (e) {
			// Ignore storage errors.
		}
	}

	function announce(text) {
		var live = document.querySelector('[data-tcq-live]');
		if (!live) {
			return;
		}
		live.textContent = '';
		window.setTimeout(function () {
			live.textContent = text;
		}, 30);
	}

	function buildKey(item) {
		var attrs = item.attributes || {};
		var keys = Object.keys(attrs).sort();
		var sig = keys
			.map(function (k) {
				var v = attrs[k];
				return k + '=' + (v && v.raw ? String(v.raw) : '');
			})
			.join(';');
		var note = String(item.note || '').trim().toLowerCase();
		return [item.product_id || 0, item.variation_id || 0, sig, note].join('|');
	}

	function totalCount(list) {
		return list.reduce(function (acc, it) {
			return acc + Math.max(1, parseInt(it.qty, 10) || 1);
		}, 0);
	}

	function escapeHtml(str) {
		return String(str || '')
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;')
			.replace(/'/g, '&#39;');
	}

	function formatMessage(list, vehicle) {
		var lines = [];
		if (cfg.greeting) {
			lines.push(cfg.greeting);
		}
		if (vehicle && vehicle.trim()) {
			lines.push(cfg.i18n.vehiclePrefix + ' ' + vehicle.trim());
		}

		list.forEach(function (it, idx) {
			var parts = [];
			parts.push(String(idx + 1) + ') ' + it.name);
			if (it.sku) {
				parts.push(it.sku);
			}
			var unit = it.unit || cfg.i18n.defaultUnit;
			var qtyText = String(it.qty) + ' ' + unit;
			if (it.pcs_per_unit && parseInt(it.pcs_per_unit, 10) > 0) {
				var pcsText = cfg.i18n.pcsPerUnitTpl
					.replace('{pcs}', String(it.pcs_per_unit))
					.replace('{unit}', unit);
				qtyText += ' (' + pcsText + ')';
			}
			parts.push(qtyText);

			var attrKeys = Object.keys(it.attributes || {});
			if (attrKeys.length) {
				var attrStr = attrKeys
					.map(function (k) {
						var a = it.attributes[k];
						return a.label + ': ' + a.value;
					})
					.join(' | ');
				parts.push(attrStr);
			}
			if (it.note && it.note.trim()) {
				parts.push(cfg.i18n.notePrefix + ' ' + it.note.trim());
			}
			if (it.url) {
				parts.push(it.url);
			}
			lines.push(parts.join(' — '));
		});

		if (cfg.closing) {
			lines.push(cfg.closing);
		}
		return lines.join('\n');
	}

	function syncCounters(list) {
		var count = totalCount(list);
		document.querySelectorAll('[data-tcq-count]').forEach(function (el) {
			el.textContent = String(count);
		});

		var bar = document.querySelector('[data-tcq-mobile-bar]');
		if (bar) {
			if (count > 0) {
				bar.hidden = false;
				document.body.classList.add('tcq-has-bar');
			} else {
				bar.hidden = true;
				document.body.classList.remove('tcq-has-bar');
			}
		}
	}

	function injectHeaderTrigger() {
		var slot = document.querySelector('.tc-header-actions');
		if (!slot || slot.querySelector('[data-tcq-header-btn]')) {
			return;
		}
		var btn = document.createElement('button');
		btn.type = 'button';
		btn.className = 'tcq-btn tcq-btn--secondary tcq-header-btn';
		btn.setAttribute('data-tcq-open-drawer', '');
		btn.setAttribute('data-tcq-header-btn', '');
		btn.innerHTML =
			'<span>' + escapeHtml(cfg.i18n.headerBtnLabel) + '</span> ' +
			'<span class="tcq-count-pill" data-tcq-count>0</span>';
		slot.appendChild(btn);
		var fab = document.querySelector('[data-tcq-fab]');
		if (fab) {
			fab.hidden = true;
		}
	}

	function renderDrawer(warnings) {
		var list = loadList();
		var vehicle = loadVehicle();
		syncCounters(list);

		var itemsEl = document.querySelector('[data-tcq-items]');
		var previewWrap = document.querySelector('[data-tcq-preview-wrap]');
		var previewEl = document.querySelector('[data-tcq-preview]');
		var footEl = document.querySelector('[data-tcq-foot]');
		var warnEl = document.querySelector('[data-tcq-warnings]');
		var lenWarnEl = document.querySelector('[data-tcq-length-warning]');
		var waLink = document.querySelector('[data-tcq-wa-link]');
		var vehInput = document.querySelector('[data-tcq-drawer-vehicle]');

		var vehBox = document.querySelector('[data-tcq-vehicle-box]');
		if (vehBox) {
			var hasYmm = !!document.querySelector('[data-tcq-ymm]');
			vehBox.hidden = !(hasYmm || (vehicle && vehicle.trim().length > 0));
		}
		if (vehInput && vehInput.value !== vehicle) {
			vehInput.value = vehicle;
		}

		if (warnEl) {
			if (warnings && warnings.length) {
				warnEl.hidden = false;
				warnEl.innerHTML = warnings.map(function (w) { return '<div>' + escapeHtml(w) + '</div>'; }).join('');
			} else {
				warnEl.hidden = true;
				warnEl.innerHTML = '';
			}
		}

		if (!itemsEl) {
			return;
		}

		if (!list.length) {
			itemsEl.innerHTML = '<div class="tcq-empty">' + escapeHtml(cfg.i18n.emptyList) + '</div>';
			if (previewWrap) previewWrap.hidden = true;
			if (footEl) footEl.hidden = true;
			return;
		}

		itemsEl.innerHTML = list
			.map(function (it, idx) {
				var unit = it.unit || cfg.i18n.defaultUnit;
				var metaBits = [];
				if (it.sku) {
					metaBits.push('<bdi dir="ltr" class="tcq-sku">' + escapeHtml(it.sku) + '</bdi>');
				}
				if (it.in_stock === false) {
					metaBits.push('<span class="tcq-stock tcq-stock--out">' + escapeHtml(cfg.i18n.outOfStockTag) + '</span>');
				}
				var attrLines = Object.keys(it.attributes || {})
					.map(function (k) {
						var a = it.attributes[k];
						return escapeHtml(a.label) + ': <strong>' + escapeHtml(a.value) + '</strong>';
					})
					.join(' · ');

				var pcsLine = '';
				if (it.pcs_per_unit && parseInt(it.pcs_per_unit, 10) > 0) {
					pcsLine = cfg.i18n.pcsPerUnitTpl
						.replace('{pcs}', String(it.pcs_per_unit))
						.replace('{unit}', unit);
				}

				return (
					'<div class="tcq-item" data-tcq-item-idx="' + idx + '">' +
						'<div class="tcq-item__top">' +
							'<span class="tcq-item__name">' + escapeHtml(it.name) + '</span>' +
							'<button type="button" class="tcq-item__remove" data-tcq-remove="' + idx + '">' + escapeHtml(cfg.i18n.removeLabel) + '</button>' +
						'</div>' +
						(metaBits.length ? '<div class="tcq-card__meta-row">' + metaBits.join(' ') + '</div>' : '') +
						(attrLines ? '<p class="tcq-item__details">' + attrLines + '</p>' : '') +
						(it.note ? '<p class="tcq-item__details">' + escapeHtml(cfg.i18n.notePrefix + ' ' + it.note) + '</p>' : '') +
						(pcsLine ? '<p class="tcq-item__details">' + escapeHtml(pcsLine) + '</p>' : '') +
						'<div class="tcq-item__controls">' +
							'<div class="tcq-stepper">' +
								'<button type="button" data-tcq-dec="' + idx + '" aria-label="' + escapeHtml(cfg.i18n.decreaseLabel) + '">−</button>' +
								'<span>' + escapeHtml(String(it.qty)) + '</span>' +
								'<button type="button" data-tcq-inc="' + idx + '" aria-label="' + escapeHtml(cfg.i18n.increaseLabel) + '">+</button>' +
							'</div>' +
							'<span class="tcq-item__details">' +
								escapeHtml(unit) +
								(it.min_qty > 1 ? ' (' + escapeHtml(cfg.i18n.minQtyNote + ' ' + it.min_qty) + ')' : '') +
							'</span>' +
						'</div>' +
					'</div>'
				);
			})
			.join('');

		var msg = formatMessage(list, vehicle);
		if (previewWrap) previewWrap.hidden = false;
		if (previewEl) previewEl.value = msg;
		if (footEl) footEl.hidden = false;

		if (waLink && cfg.whatsappNumber) {
			var encoded = encodeURIComponent(msg);
			var url = 'https://wa.me/' + cfg.whatsappNumber + '?text=' + encoded;
			waLink.setAttribute('href', url);
			if (lenWarnEl) {
				if (url.length > 2400) {
					lenWarnEl.hidden = false;
					lenWarnEl.textContent = cfg.i18n.longMsgWarning;
				} else {
					lenWarnEl.hidden = true;
				}
			}
		} else if (lenWarnEl) {
			lenWarnEl.hidden = true;
		}
	}

	function validateWithServer() {
		var list = loadList();
		if (!list.length || !window.fetch) {
			renderDrawer([]);
			return;
		}
		var body = new window.FormData();
		body.append('action', 'tcq_validate_items');
		body.append('nonce', cfg.nonce);
		body.append('items', JSON.stringify(list));

		window.fetch(cfg.ajaxUrl, { method: 'POST', credentials: 'same-origin', body: body })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				if (!res || !res.success || !res.data) {
					renderDrawer([]);
					return;
				}
				var warnings = res.data.warnings || [];
				var next = [];
				(res.data.items || []).forEach(function (v) {
					if (v.status === 'ok' || v.status === 'out_of_stock') {
						next.push({
							key: v.key,
							product_id: v.product_id,
							variation_id: v.variation_id,
							name: v.name,
							sku: v.sku,
							url: v.url,
							attributes: v.attributes || {},
							qty: v.qty,
							min_qty: v.min_qty || 1,
							unit: v.unit || '',
							pcs_per_unit: v.pcs_per_unit || 0,
							note: v.note || '',
							in_stock: v.in_stock !== false
						});
					}
				});
				saveList(next);
				renderDrawer(warnings);
			})
			.catch(function () {
				renderDrawer([]);
			});
	}

	function addItem(item) {
		if (item.in_stock === false) {
			announce(cfg.i18n.outOfStockErr);
			return false;
		}
		var min = Math.max(1, parseInt(item.min_qty, 10) || 1);
		item.min_qty = min;
		item.qty = Math.max(min, parseInt(item.qty, 10) || min);
		item.key = buildKey(item);

		var list = loadList();
		var found = -1;
		for (var i = 0; i < list.length; i++) {
			if (buildKey(list[i]) === item.key) {
				found = i;
				break;
			}
		}
		if (found >= 0) {
			list[found].qty = Math.max(min, (parseInt(list[found].qty, 10) || 0) + item.qty);
		} else {
			list.push(item);
		}
		saveList(list);
		syncCounters(list);
		announce(cfg.i18n.addedNotice);
		return true;
	}

	function openDrawer() {
		var drawer = document.getElementById('tcq-drawer');
		var backdrop = document.querySelector('[data-tcq-backdrop]');
		if (!drawer || !backdrop) {
			return;
		}
		lastFocused = document.activeElement;
		backdrop.hidden = false;
		drawer.hidden = false;
		renderDrawer([]);
		validateWithServer();
		drawer.focus();
	}

	function closeDrawer() {
		var drawer = document.getElementById('tcq-drawer');
		var backdrop = document.querySelector('[data-tcq-backdrop]');
		if (!drawer || !backdrop) {
			return;
		}
		drawer.hidden = true;
		backdrop.hidden = true;
		if (lastFocused && typeof lastFocused.focus === 'function') {
			lastFocused.focus();
		}
	}

	function initYmmForms() {
		// Sync URL vehicle selection into localStorage when present.
		var params = new window.URLSearchParams(window.location.search);
		var qMake = params.get('tcq_make') || '';
		var qModel = params.get('tcq_model') || '';
		var qYear = params.get('tcq_year') || '';
		var qTrim = params.get('tcq_trim') || '';
		if (qMake) {
			var combined = [qMake, qModel, qYear, qTrim].filter(Boolean).join(' ');
			saveVehicle(combined);
		}

		document.querySelectorAll('[data-tcq-ymm]').forEach(function (form) {
			var index = {};
			try {
				index = JSON.parse(form.getAttribute('data-index') || '{}');
			} catch (e) {
				index = {};
			}
			var makeSel = form.querySelector('[data-tcq-make]');
			var modelSel = form.querySelector('[data-tcq-model]');
			var yearSel = form.querySelector('[data-tcq-year]');
			var trimInput = form.querySelector('[data-tcq-trim]');

			function fillSelect(sel, values, placeholder) {
				sel.innerHTML = '<option value="">' + escapeHtml(placeholder) + '</option>';
				values.forEach(function (v) {
					var opt = document.createElement('option');
					opt.value = v;
					opt.textContent = v;
					sel.appendChild(opt);
				});
				sel.disabled = values.length === 0;
			}

			function persistFromForm() {
				var vals = [makeSel.value, modelSel.value, yearSel.value, trimInput ? trimInput.value.trim() : ''].filter(Boolean);
				saveVehicle(vals.join(' '));
			}

			if (makeSel) {
				makeSel.addEventListener('change', function () {
					var models = makeSel.value && index[makeSel.value] ? Object.keys(index[makeSel.value]) : [];
					fillSelect(modelSel, models, cfg.i18n.selectModel);
					fillSelect(yearSel, [], cfg.i18n.selectYear);
					persistFromForm();
				});
			}
			if (modelSel) {
				modelSel.addEventListener('change', function () {
					var years =
						makeSel.value && modelSel.value && index[makeSel.value] && index[makeSel.value][modelSel.value]
							? index[makeSel.value][modelSel.value]
							: [];
					fillSelect(yearSel, years, cfg.i18n.selectYear);
					persistFromForm();
				});
			}
			if (yearSel) {
				yearSel.addEventListener('change', persistFromForm);
			}
			if (trimInput) {
				trimInput.addEventListener('input', persistFromForm);
			}
			var clearBtn = form.querySelector('[data-tcq-ymm-clear]');
			if (clearBtn) {
				clearBtn.addEventListener('click', function () {
					saveVehicle('');
				});
			}
		});
	}

	function handleSingleAdd(btn) {
		var box = btn.closest('[data-tcq-single-box]');
		if (!box) return;
		var errEl = box.querySelector('[data-tcq-single-error]');
		if (errEl) {
			errEl.hidden = true;
			errEl.textContent = '';
		}

		var isVariable = box.getAttribute('data-variable') === '1';
		var pid = parseInt(box.getAttribute('data-product-id'), 10) || 0;
		var qtyEl = box.querySelector('[data-tcq-single-qty]');
		var noteEl = box.querySelector('[data-tcq-single-note]');
		var qty = qtyEl ? parseInt(qtyEl.value, 10) || 1 : 1;
		var note = noteEl ? noteEl.value.trim() : '';
		var variationId = 0;
		var sku = btn.getAttribute('data-sku') || '';
		var inStock = btn.getAttribute('data-in-stock') !== '0';
		var attributes = {};

		if (isVariable) {
			var scope = box.querySelector('[data-tcq-fallback-attrs]') || document.querySelector('form.variations_form');
			var selects = scope ? scope.querySelectorAll('select[name^="attribute_"]') : [];
			if (!scope || !selects.length) {
				if (errEl) {
					errEl.textContent = cfg.i18n.selectOptionsErr;
					errEl.hidden = false;
				}
				return;
			}
			var missing = false;
			selects.forEach(function (sel) {
				var name = sel.getAttribute('name');
				var raw = sel.value;
				if (!raw) {
					missing = true;
					return;
				}
				var opt = sel.options[sel.selectedIndex];
				var labelEl = scope.querySelector('label[for="' + sel.id + '"]');
				attributes[name] = {
					label: labelEl ? labelEl.textContent.trim() : name.replace('attribute_', ''),
					value: opt ? opt.textContent.trim() : raw,
					raw: raw
				};
			});

			var varInput = document.querySelector('form.variations_form input.variation_id');
			variationId = varInput ? parseInt(varInput.value, 10) || 0 : 0;

			// Match against embedded variations if WooCommerce script hasn't populated variation_id yet.
			var variations = [];
			try {
				variations = JSON.parse(box.getAttribute('data-variations') || '[]');
			} catch (e) {
				variations = [];
			}
			if (!missing && variations.length) {
				var matched = variations.find(function (v) {
					if (variationId && v.variation_id === variationId) return true;
					return Object.keys(v.attributes || {}).every(function (k) {
						var expected = v.attributes[k];
						return expected === '' || (attributes[k] && attributes[k].raw === expected);
					});
				});
				if (matched) {
					variationId = matched.variation_id;
					if (matched.sku) sku = matched.sku;
					inStock = matched.is_in_stock !== false;
				}
			}

			if (missing || !variationId) {
				if (errEl) {
					errEl.textContent = cfg.i18n.selectOptionsErr;
					errEl.hidden = false;
				}
				return;
			}
		}

		if (!inStock) {
			if (errEl) {
				errEl.textContent = cfg.i18n.outOfStockErr;
				errEl.hidden = false;
			}
			return;
		}

		var ok = addItem({
			product_id: pid,
			variation_id: variationId,
			name: btn.getAttribute('data-name') || '',
			sku: sku,
			url: btn.getAttribute('data-url') || window.location.href,
			attributes: attributes,
			qty: qty,
			min_qty: parseInt(btn.getAttribute('data-min'), 10) || 1,
			unit: btn.getAttribute('data-unit') || '',
			pcs_per_unit: parseInt(btn.getAttribute('data-pcs'), 10) || 0,
			note: note,
			in_stock: true
		});

		if (ok) {
			var orig = btn.textContent;
			btn.textContent = '✓ ' + cfg.i18n.addedNotice;
			window.setTimeout(function () {
				btn.textContent = orig;
			}, 1400);
		}
	}

	document.addEventListener('click', function (e) {
		var openBtn = e.target.closest('[data-tcq-open-drawer]');
		if (openBtn) {
			e.preventDefault();
			openDrawer();
			return;
		}

		if (e.target.closest('[data-tcq-close-drawer]') || e.target.matches('[data-tcq-backdrop]')) {
			e.preventDefault();
			closeDrawer();
			return;
		}

		var addBtn = e.target.closest('[data-tcq-add]');
		if (addBtn) {
			e.preventDefault();
			var row = addBtn.closest('[data-tcq-qo-row]');
			var qtyInput = row ? row.querySelector('[data-tcq-qo-qty]') : null;
			var qty = qtyInput ? parseInt(qtyInput.value, 10) || 1 : parseInt(addBtn.getAttribute('data-min'), 10) || 1;
			var added = addItem({
				product_id: parseInt(addBtn.getAttribute('data-product-id'), 10) || 0,
				variation_id: parseInt(addBtn.getAttribute('data-variation-id'), 10) || 0,
				name: addBtn.getAttribute('data-name') || '',
				sku: addBtn.getAttribute('data-sku') || '',
				url: addBtn.getAttribute('data-url') || '',
				attributes: {},
				qty: qty,
				min_qty: parseInt(addBtn.getAttribute('data-min'), 10) || 1,
				unit: addBtn.getAttribute('data-unit') || '',
				pcs_per_unit: parseInt(addBtn.getAttribute('data-pcs'), 10) || 0,
				note: '',
				in_stock: addBtn.getAttribute('data-in-stock') !== '0'
			});
			if (added) {
				var prev = addBtn.textContent;
				addBtn.textContent = '✓ ' + cfg.i18n.addedNotice;
				window.setTimeout(function () { addBtn.textContent = prev; }, 1200);
			}
			return;
		}

		var singleBtn = e.target.closest('[data-tcq-single-add]');
		if (singleBtn) {
			e.preventDefault();
			handleSingleAdd(singleBtn);
			return;
		}

		var incBtn = e.target.closest('[data-tcq-inc]');
		if (incBtn) {
			var idxInc = parseInt(incBtn.getAttribute('data-tcq-inc'), 10);
			var listInc = loadList();
			if (listInc[idxInc]) {
				listInc[idxInc].qty = (parseInt(listInc[idxInc].qty, 10) || 1) + 1;
				saveList(listInc);
				renderDrawer([]);
			}
			return;
		}

		var decBtn = e.target.closest('[data-tcq-dec]');
		if (decBtn) {
			var idxDec = parseInt(decBtn.getAttribute('data-tcq-dec'), 10);
			var listDec = loadList();
			if (listDec[idxDec]) {
				var min = Math.max(1, parseInt(listDec[idxDec].min_qty, 10) || 1);
				listDec[idxDec].qty = Math.max(min, (parseInt(listDec[idxDec].qty, 10) || min) - 1);
				saveList(listDec);
				renderDrawer([]);
			}
			return;
		}

		var remBtn = e.target.closest('[data-tcq-remove]');
		if (remBtn) {
			var idxRem = parseInt(remBtn.getAttribute('data-tcq-remove'), 10);
			var listRem = loadList();
			listRem.splice(idxRem, 1);
			saveList(listRem);
			announce(cfg.i18n.removedNotice);
			renderDrawer([]);
			return;
		}

		if (e.target.closest('[data-tcq-clear]')) {
			if (window.confirm(cfg.i18n.confirmClear)) {
				saveList([]);
				renderDrawer([]);
			}
			return;
		}

		if (e.target.closest('[data-tcq-copy]')) {
			var preview = document.querySelector('[data-tcq-preview]');
			var status = document.querySelector('[data-tcq-copy-status]');
			if (!preview) return;
			if (navigator.clipboard && navigator.clipboard.writeText) {
				navigator.clipboard.writeText(preview.value).then(
					function () { if (status) status.textContent = cfg.i18n.copied; },
					function () {
						preview.select();
						if (status) status.textContent = cfg.i18n.copyFallback;
					}
				);
			} else {
				preview.select();
				if (status) status.textContent = cfg.i18n.copyFallback;
			}
		}
	});

	document.addEventListener('keydown', function (e) {
		var drawer = document.getElementById('tcq-drawer');
		if (!drawer || drawer.hidden) return;
		if (e.key === 'Escape') {
			e.preventDefault();
			closeDrawer();
		} else if (e.key === 'Tab') {
			var focusables = drawer.querySelectorAll('a[href], button:not(:disabled), input:not(:disabled), textarea:not(:disabled), select:not(:disabled)');
			if (!focusables.length) return;
			var first = focusables[0];
			var last = focusables[focusables.length - 1];
			if (e.shiftKey && document.activeElement === first) {
				e.preventDefault();
				last.focus();
			} else if (!e.shiftKey && document.activeElement === last) {
				e.preventDefault();
				first.focus();
			}
		}
	});

	document.addEventListener('input', function (e) {
		if (e.target && e.target.matches('[data-tcq-drawer-vehicle]')) {
			saveVehicle(e.target.value);
			var list = loadList();
			var previewEl = document.querySelector('[data-tcq-preview]');
			var waLink = document.querySelector('[data-tcq-wa-link]');
			if (previewEl && list.length) {
				var msg = formatMessage(list, e.target.value);
				previewEl.value = msg;
				if (waLink && cfg.whatsappNumber) {
					waLink.setAttribute('href', 'https://wa.me/' + cfg.whatsappNumber + '?text=' + encodeURIComponent(msg));
				}
			}
		}
	});

	function boot() {
		injectHeaderTrigger();
		initYmmForms();
		syncCounters(loadList());
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
