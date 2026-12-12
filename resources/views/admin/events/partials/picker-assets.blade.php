<script>
    /**
     * Reusable Custom Dropdown & Custom DateTime Picker for MJE #4 Admin Events
     */
    window.MjePickers = {
        monthNames: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
        shortMonths: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'],
        dayHeaders: ['Sn', 'Sl', 'Rb', 'Km', 'Jm', 'Sb', 'Mg'],

        initDropdowns() {
            document.querySelectorAll('.custom-dropdown').forEach(wrap => {
                if (wrap.dataset.dropdownInit === '1') return;
                wrap.dataset.dropdownInit = '1';

                const select = wrap.querySelector('select');
                const trigger = wrap.querySelector('.dropdown-trigger');
                const labelEl = wrap.querySelector('.dropdown-label');
                const menu = wrap.querySelector('.dropdown-menu');
                const chevron = wrap.querySelector('.dropdown-chevron');
                if (!select || !trigger || !menu) return;

                const renderOptions = () => {
                    menu.innerHTML = '';
                    Array.from(select.options).forEach(opt => {
                        if (opt.disabled && opt.value === '') return;
                        const isSelected = opt.value === select.value;
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = `w-full px-3.5 py-2 text-left text-xs sm:text-sm flex items-center justify-between transition-colors ${
                            isSelected
                                ? 'bg-slate-900 text-white font-bold'
                                : 'text-slate-700 hover:bg-slate-100 font-medium'
                        }`;
                        btn.innerHTML = `<span class="truncate">${opt.textContent}</span>${
                            isSelected ? '<i class="fa-solid fa-check text-[10px] text-sky-400 ml-2"></i>' : ''
                        }`;
                        btn.addEventListener('click', (e) => {
                            e.stopPropagation();
                            select.value = opt.value;
                            if (labelEl) labelEl.textContent = opt.textContent;
                            menu.classList.add('hidden');
                            chevron?.classList.remove('rotate-180');
                            renderOptions();
                            select.dispatchEvent(new Event('change', { bubbles: true }));
                        });
                        menu.appendChild(btn);
                    });
                };

                const syncFromSelect = () => {
                    const activeOpt = select.options[select.selectedIndex];
                    if (labelEl && activeOpt) {
                        labelEl.textContent = activeOpt.textContent;
                    }
                    renderOptions();
                };

                wrap.syncDropdown = syncFromSelect;
                select.addEventListener('change', syncFromSelect);

                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isHidden = menu.classList.contains('hidden');
                    window.MjePickers.closeAllPopovers();
                    if (isHidden) {
                        renderOptions();
                        menu.classList.remove('hidden');
                        chevron?.classList.add('rotate-180');
                    }
                });

                syncFromSelect();
            });
        },

        initDateTimePickers(eventDatesMap = {}) {
            document.querySelectorAll('.custom-datetime-picker').forEach(wrap => {
                if (wrap.dataset.dtInit === '1') return;
                wrap.dataset.dtInit = '1';

                const hiddenInput = wrap.querySelector('input[type="hidden"]');
                const trigger = wrap.querySelector('.dt-trigger');
                const labelEl = wrap.querySelector('.dt-label');
                const popover = wrap.querySelector('.dt-popover');
                if (!hiddenInput || !trigger || !popover) return;

                let state = {
                    year: 2025,
                    month: 8, // 0-indexed (8 = September)
                    day: 12,
                    hour: '08',
                    minute: '00',
                    viewYear: 2025,
                    viewMonth: 8
                };

                const parseValue = (val) => {
                    const match = String(val || '').match(/^(\d{4})-(\d{2})-(\d{2})[T ](\d{2}):(\d{2})/);
                    if (match) {
                        state.year = parseInt(match[1], 10);
                        state.month = parseInt(match[2], 10) - 1;
                        state.day = parseInt(match[3], 10);
                        state.hour = match[4];
                        state.minute = match[5];
                        state.viewYear = state.year;
                        state.viewMonth = state.month;
                    }
                };

                const formatValue = () => {
                    const m = String(state.month + 1).padStart(2, '0');
                    const d = String(state.day).padStart(2, '0');
                    return `${state.year}-${m}-${d}T${state.hour}:${state.minute}`;
                };

                const formatDisplay = () => {
                    const d = String(state.day).padStart(2, '0');
                    const mName = window.MjePickers.shortMonths[state.month] || '';
                    return `${d} ${mName} ${state.year} · ${state.hour}:${state.minute}`;
                };

                const commitState = () => {
                    hiddenInput.value = formatValue();
                    if (labelEl) {
                        labelEl.textContent = formatDisplay();
                        labelEl.classList.remove('text-slate-400');
                        labelEl.classList.add('text-slate-800');
                    }
                };

                const renderPopover = () => {
                    const firstDay = new Date(state.viewYear, state.viewMonth, 1).getDay();
                    const offset = (firstDay + 6) % 7; // Monday = 0
                    const daysInMonth = new Date(state.viewYear, state.viewMonth + 1, 0).getDate();

                    const quickDaysHtml = Object.entries(eventDatesMap).map(([dayNum, dateStr]) => {
                        const parts = dateStr.split('-').map(Number);
                        const isSelected = state.year === parts[0] && (state.month + 1) === parts[1] && state.day === parts[2];
                        return `<button type="button" data-quick-date="${dateStr}"
                            class="px-2.5 py-1 rounded-lg text-[11px] font-bold border transition-colors ${
                                isSelected
                                    ? 'bg-slate-900 text-white border-slate-900'
                                    : 'bg-slate-50 hover:bg-slate-100 text-slate-700 border-slate-200'
                            }">H${dayNum} (${String(parts[2]).padStart(2, '0')} ${window.MjePickers.shortMonths[parts[1] - 1]})</button>`;
                    }).join('');

                    let calendarCells = '';
                    for (let i = 0; i < offset; i++) {
                        calendarCells += `<div></div>`;
                    }
                    for (let d = 1; d <= daysInMonth; d++) {
                        const isSelected = state.year === state.viewYear && state.month === state.viewMonth && state.day === d;
                        calendarCells += `<button type="button" data-pick-day="${d}"
                            class="h-8 w-8 mx-auto rounded-lg text-xs font-semibold flex items-center justify-center transition-colors ${
                                isSelected
                                    ? 'bg-sky-600 text-white font-bold'
                                    : 'text-slate-700 hover:bg-slate-100'
                            }">${d}</button>`;
                    }

                    const hoursHtml = Array.from({ length: 18 }, (_, i) => String(i + 6).padStart(2, '0')).map(h => {
                        const active = state.hour === h;
                        return `<button type="button" data-pick-hour="${h}"
                            class="w-full py-1.5 rounded-lg text-xs font-bold tabular-nums transition-colors ${
                                active ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100'
                            }">${h}</button>`;
                    }).join('');

                    const minutesList = ['00', '05', '10', '15', '20', '25', '30', '35', '40', '45', '50', '55'];
                    const minsHtml = minutesList.map(m => {
                        const active = state.minute === m;
                        return `<button type="button" data-pick-min="${m}"
                            class="w-full py-1.5 rounded-lg text-xs font-bold tabular-nums transition-colors ${
                                active ? 'bg-sky-600 text-white' : 'text-slate-600 hover:bg-slate-100'
                            }">${m}</button>`;
                    }).join('');

                    popover.innerHTML = `
                        <div class="p-3.5 space-y-3">
                            ${quickDaysHtml ? `<div class="flex flex-wrap gap-1.5 pb-2.5 border-b border-slate-100">${quickDaysHtml}</div>` : ''}
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3.5">
                                <!-- Calendar -->
                                <div class="sm:col-span-7">
                                    <div class="flex items-center justify-between mb-2">
                                        <button type="button" data-nav-month="-1" class="w-7 h-7 rounded-lg border border-slate-200 hover:bg-slate-100 text-slate-600 flex items-center justify-center text-xs">
                                            <i class="fa-solid fa-chevron-left text-[10px]"></i>
                                        </button>
                                        <span class="text-xs font-extrabold text-slate-900">
                                            ${window.MjePickers.monthNames[state.viewMonth]} ${state.viewYear}
                                        </span>
                                        <button type="button" data-nav-month="1" class="w-7 h-7 rounded-lg border border-slate-200 hover:bg-slate-100 text-slate-600 flex items-center justify-center text-xs">
                                            <i class="fa-solid fa-chevron-right text-[10px]"></i>
                                        </button>
                                    </div>
                                    <div class="grid grid-cols-7 gap-1 text-center text-[10px] font-bold text-slate-400 mb-1">
                                        ${window.MjePickers.dayHeaders.map(dh => `<span>${dh}</span>`).join('')}
                                    </div>
                                    <div class="grid grid-cols-7 gap-1">${calendarCells}</div>
                                </div>

                                <!-- Time Picker (Jam & Menit) -->
                                <div class="sm:col-span-5 sm:border-l sm:border-slate-100 sm:pl-3 flex flex-col">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2 text-center">Jam : Menit</p>
                                    <div class="grid grid-cols-2 gap-1.5 flex-1">
                                        <div class="max-h-44 overflow-y-auto pr-1 space-y-1 border border-slate-100 rounded-xl p-1 bg-slate-50/70">
                                            ${hoursHtml}
                                        </div>
                                        <div class="max-h-44 overflow-y-auto pr-1 space-y-1 border border-slate-100 rounded-xl p-1 bg-slate-50/70">
                                            ${minsHtml}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-2.5 border-t border-slate-100 flex items-center justify-between gap-2">
                                <span class="text-[11px] font-bold text-slate-700 tabular-nums">${formatDisplay()}</span>
                                <button type="button" data-dt-done
                                    class="px-3.5 py-1.5 rounded-lg bg-slate-900 hover:bg-sky-600 text-white text-[11px] font-bold transition-colors">
                                    Terapkan
                                </button>
                            </div>
                        </div>
                    `;

                    popover.querySelectorAll('[data-quick-date]').forEach(btn => {
                        btn.addEventListener('click', (e) => {
                            e.stopPropagation();
                            const [y, m, d] = btn.dataset.quickDate.split('-').map(Number);
                            state.year = y; state.month = m - 1; state.day = d;
                            state.viewYear = y; state.viewMonth = m - 1;
                            commitState();
                            renderPopover();
                        });
                    });

                    popover.querySelectorAll('[data-nav-month]').forEach(btn => {
                        btn.addEventListener('click', (e) => {
                            e.stopPropagation();
                            const dir = parseInt(btn.dataset.navMonth, 10);
                            const next = new Date(state.viewYear, state.viewMonth + dir, 1);
                            state.viewYear = next.getFullYear();
                            state.viewMonth = next.getMonth();
                            renderPopover();
                        });
                    });

                    popover.querySelectorAll('[data-pick-day]').forEach(btn => {
                        btn.addEventListener('click', (e) => {
                            e.stopPropagation();
                            state.year = state.viewYear;
                            state.month = state.viewMonth;
                            state.day = parseInt(btn.dataset.pickDay, 10);
                            commitState();
                            renderPopover();
                        });
                    });

                    popover.querySelectorAll('[data-pick-hour]').forEach(btn => {
                        btn.addEventListener('click', (e) => {
                            e.stopPropagation();
                            state.hour = btn.dataset.pickHour;
                            commitState();
                            renderPopover();
                        });
                    });

                    popover.querySelectorAll('[data-pick-min]').forEach(btn => {
                        btn.addEventListener('click', (e) => {
                            e.stopPropagation();
                            state.minute = btn.dataset.pickMin;
                            commitState();
                            renderPopover();
                        });
                    });

                    popover.querySelector('[data-dt-done]')?.addEventListener('click', (e) => {
                        e.stopPropagation();
                        commitState();
                        popover.classList.add('hidden');
                    });
                };

                wrap.setDateTimeValue = (val) => {
                    parseValue(val);
                    commitState();
                };

                if (hiddenInput.value) {
                    parseValue(hiddenInput.value);
                    commitState();
                }

                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isHidden = popover.classList.contains('hidden');
                    window.MjePickers.closeAllPopovers();
                    if (isHidden) {
                        parseValue(hiddenInput.value);
                        renderPopover();
                        popover.classList.remove('hidden');
                    }
                });

                popover.addEventListener('click', (e) => e.stopPropagation());
            });
        },

        closeAllPopovers() {
            document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.add('hidden'));
            document.querySelectorAll('.dropdown-chevron').forEach(c => c.classList.remove('rotate-180'));
            document.querySelectorAll('.dt-popover').forEach(p => p.classList.add('hidden'));
        }
    };

    document.addEventListener('click', () => window.MjePickers?.closeAllPopovers());
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') window.MjePickers?.closeAllPopovers();
    });
</script>
