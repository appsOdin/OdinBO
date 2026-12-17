<?php
$csrfToken = $csrfToken ?? get_csrf_token();
?>
<section class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="fw-semibold mb-1">Registro de horas</h2>
        <p class="text-muted m-0">Consultas y linea de tiempo de marcaciones por colaborador.</p>
    </div>
</section>

<div class="card border-0 shadow-sm attendance-card attendance-filters mb-4">
    <div class="card-body">
        <div class="attendance-filter-heading">
            <div>
                <h3>Filtros de consulta</h3>
                <p>Selecciona un colaborador y el período que deseas consultar.</p>
            </div>
        </div>
        <input type="hidden" id="attendanceCsrfToken" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <form id="attendanceSearchForm" novalidate>
            <div class="row g-3 align-items-end">
                <div class="col-lg-5">
                    <label for="attendanceEmployer" class="form-label">Colaborador <span class="text-danger">*</span></label>
                    <select class="form-select" id="attendanceEmployer" required>
                        <option value="">Cargando colaboradores...</option>
                    </select>
                    <div class="invalid-feedback">Seleccione un colaborador.</div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <label for="attendanceStartDate" class="form-label">Fecha inicio <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="attendanceStartDate" required>
                    <div class="invalid-feedback">Seleccione la fecha inicio.</div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <label for="attendanceEndDate" class="form-label">Fecha fin <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="attendanceEndDate" required>
                    <div class="invalid-feedback">Seleccione la fecha fin.</div>
                </div>
                <div class="col-lg-3">
                    <button type="submit" class="btn btn-primary w-100" id="attendanceSearchBtn">
                        <span class="spinner-border spinner-border-sm d-none me-1" id="attendanceSearchSpinner" aria-hidden="true"></span>
                        Buscar
                    </button>
                </div>
            </div>
        </form>
        <div id="attendanceEmployerStatus" class="small text-muted mt-2 d-none"></div>
    </div>
</div>

<div id="attendanceResults" class="attendance-results" aria-live="polite">
    <div class="card border-0 shadow-sm attendance-card">
        <div class="card-body text-center text-muted py-4">Seleccione los filtros para consultar las marcaciones.</div>
    </div>
</div>

<script>
(() => {
    document.body.classList.add('attendance-report-page');
    const form = document.getElementById('attendanceSearchForm');
    const employerSelect = document.getElementById('attendanceEmployer');
    const startDateInput = document.getElementById('attendanceStartDate');
    const endDateInput = document.getElementById('attendanceEndDate');
    const searchBtn = document.getElementById('attendanceSearchBtn');
    const searchSpinner = document.getElementById('attendanceSearchSpinner');
    const employerStatus = document.getElementById('attendanceEmployerStatus');
    const results = document.getElementById('attendanceResults');
    let searching = false;
    let employersLoading = false;

    const escapeHtml = (value) => {
        const element = document.createElement('span');
        element.textContent = String(value ?? '');
        return element.innerHTML;
    };

    const notify = async (message, icon = 'warning') => {
        if (window.Swal?.fire) {
            await window.Swal.fire({ icon, text: message, confirmButtonText: 'Aceptar' });
            return;
        }
        alert(message);
    };

    const parseEventTime = (value) => {
        const match = String(value || '').match(/^(\d{4})-(\d{2})-(\d{2})[ T](\d{2}):(\d{2}):(\d{2})(?:\.\d+)?$/);
        if (!match) {
            return null;
        }
        return {
            date: `${match[1]}-${match[2]}-${match[3]}`,
            time: `${match[4]}:${match[5]}:${match[6]}`,
            timestamp: Date.UTC(
                Number(match[1]),
                Number(match[2]) - 1,
                Number(match[3]),
                Number(match[4]),
                Number(match[5]),
                Number(match[6])
            )
        };
    };

    const formatDuration = (milliseconds) => {
        let seconds = Math.max(0, Math.floor(milliseconds / 1000));
        const hours = Math.floor(seconds / 3600);
        seconds %= 3600;
        const minutes = Math.floor(seconds / 60);
        seconds %= 60;
        return [hours, minutes, seconds].map((part) => String(part).padStart(2, '0')).join(':');
    };

    const formatDate = (dateText) => {
        const match = String(dateText).match(/^(\d{4})-(\d{2})-(\d{2})$/);
        if (!match) {
            return escapeHtml(dateText);
        }
        const date = new Date(Number(match[1]), Number(match[2]) - 1, Number(match[3]));
        return new Intl.DateTimeFormat('es-CR', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }).format(date);
    };

    const loadEmployers = async () => {
        if (employersLoading) {
            return;
        }
        employersLoading = true;
        employerSelect.disabled = true;
        employerStatus.classList.remove('d-none');
        employerStatus.textContent = 'Cargando colaboradores...';

        try {
            const response = await fetch(window.APP.attendanceReportEmployersUrl, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const result = await response.json();
            if (String(result.code) !== '200') {
                employerSelect.innerHTML = '<option value="">Seleccione un colaborador</option>';
                employerStatus.textContent = 'No fue posible cargar los colaboradores.';
                await notify(result.message || 'No fue posible cargar los colaboradores.', 'error');
                return;
            }

            const employers = Array.isArray(result.data) ? result.data : [];
            if (employers.length === 0) {
                employerSelect.innerHTML = '<option value="">No existen colaboradores</option>';
                employerStatus.textContent = 'No existen colaboradores disponibles.';
                return;
            }

            employerSelect.innerHTML = '<option value="">Seleccione un colaborador</option>' + employers.map((employer) => {
                const id = String(employer.id ?? '');
                const fullname = String(employer.fullname ?? '').trim() || id;
                return `<option value="${escapeHtml(id)}">${escapeHtml(fullname)}</option>`;
            }).join('');
            employerStatus.classList.add('d-none');
        } catch (error) {
            employerSelect.innerHTML = '<option value="">Seleccione un colaborador</option>';
            employerStatus.textContent = 'No fue posible cargar los colaboradores.';
            console.error('Error al cargar los colaboradores:', error);
            await notify('Error de comunicacion al cargar los colaboradores.', 'error');
        } finally {
            employerSelect.disabled = false;
            employersLoading = false;
        }
    };

    const renderResults = (records, filters) => {
        if (!Array.isArray(records) || records.length === 0) {
            results.innerHTML = '<div class="text-center text-muted py-4">No existen marcaciones para el rango seleccionado.</div>';
            return;
        }

        const days = new Map();
        records.forEach((record) => {
            const parsed = parseEventTime(record.event_time);
            if (!parsed) {
                return;
            }
            if (!days.has(parsed.date)) {
                days.set(parsed.date, []);
            }
            days.get(parsed.date).push({ record, parsed });
        });

        const sortedDays = Array.from(days.entries()).sort(([dateA], [dateB]) => dateB.localeCompare(dateA));
        if (sortedDays.length === 0) {
            results.innerHTML = '<div class="text-center text-muted py-4">No existen marcaciones validas para mostrar.</div>';
            return;
        }

        sortedDays.forEach(([, entries]) => {
            entries.sort((a, b) => a.parsed.timestamp - b.parsed.timestamp);
        });
        const totalRecords = sortedDays.reduce((total, [, entries]) => total + entries.length, 0);
        const newestDay = sortedDays[0][1];
        const oldestDay = sortedDays[sortedDays.length - 1][1];
        const icons = {
            calendar: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4M17 3v4M3 10h18M8 14h2M14 14h2M8 18h2"/></svg>',
            marks: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5H5v14h14v-7M9 12l2 2 7-7"/><circle cx="18" cy="6" r="3"/></svg>',
            first: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l-3 2M17 4l3 3"/></svg>',
            last: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2M4 17l3 3"/></svg>'
        };
        const indicators = [
            { label: 'Días registrados', value: sortedDays.length, icon: icons.calendar },
            { label: 'Total de marcaciones', value: totalRecords, icon: icons.marks },
            { label: 'Primera marcación', value: oldestDay[0].parsed.time, icon: icons.first },
            { label: 'Última marcación', value: newestDay[newestDay.length - 1].parsed.time, icon: icons.last }
        ];
        const dashboard = `
            <header class="attendance-print-heading">
                <h2>Registro de horas</h2>
                <p>Colaborador: ${escapeHtml(filters.employer)}</p>
                <p>Período: ${escapeHtml(filters.startDate)} al ${escapeHtml(filters.endDate)}</p>
            </header>
            <section class="attendance-indicators" aria-label="Resumen del período">
                ${indicators.map((indicator) => `
                    <div class="card border-0 shadow-sm attendance-indicator">
                        <div class="attendance-indicator-icon">${indicator.icon}</div>
                        <div>
                            <div class="attendance-indicator-label">${indicator.label}</div>
                            <div class="attendance-indicator-value">${escapeHtml(indicator.value)}</div>
                        </div>
                    </div>
                `).join('')}
            </section>
            <div class="attendance-results-heading">
                <div>
                    <h3>Línea de tiempo</h3>
                    <p>Tiempo transcurrido entre marcaciones consecutivas.</p>
                </div>
                <div class="attendance-export">
                    <button type="button" class="btn btn-outline-primary" id="attendancePrintBtn">Descargar PDF</button>
                    <small class="text-muted">Selecciona «Guardar como PDF» al imprimir.</small>
                </div>
            </div>
        `;

        results.innerHTML = dashboard + sortedDays.map(([date, entries]) => {
            const first = entries[0];
            const last = entries[entries.length - 1];
            const totalMilliseconds = last.parsed.timestamp - first.parsed.timestamp;
            const fullname = entries.find((entry) => String(entry.record.fullname || '').trim())?.record.fullname || '';
            const store = entries.find((entry) => String(entry.record.store || '').trim())?.record.store || '';

            const timeline = entries.map((entry, index) => {
                const previous = index > 0 ? entries[index - 1] : null;
                const interval = previous
                    ? formatDuration(entry.parsed.timestamp - previous.parsed.timestamp)
                    : null;
                return `
                    <div class="attendance-timeline-item">
                        <div class="attendance-time">${escapeHtml(entry.parsed.time)}</div>
                        <div class="attendance-marker" aria-hidden="true"></div>
                        <div class="attendance-event">
                            <div class="attendance-event-label">Marcación ${index + 1}</div>
                            ${interval ? `<div class="attendance-interval">${escapeHtml(interval)} desde la marcación anterior</div>` : '<div class="attendance-meta">Primera marcación del día</div>'}
                            ${entry.record.device_id ? `<div class="attendance-meta">Dispositivo: ${escapeHtml(entry.record.device_id)}</div>` : ''}
                        </div>
                    </div>
                `;
            }).join('');

            return `
                <section class="card border-0 shadow-sm attendance-day">
                    <div class="attendance-day-header">
                        <div>
                            <div class="attendance-day-caption">REGISTRO DIARIO</div>
                            <h4>${formatDate(date)}</h4>
                            ${fullname ? `<div class="attendance-context"><strong>Colaborador:</strong> ${escapeHtml(fullname)}</div>` : ''}
                            ${store ? `<div class="attendance-context"><strong>Sucursal:</strong> ${escapeHtml(store)}</div>` : ''}
                        </div>
                        <span class="attendance-day-count">${entries.length} ${entries.length === 1 ? 'marcación' : 'marcaciones'}</span>
                    </div>
                    <div class="attendance-summary">
                        <div><span>Primera marcación</span><strong>${escapeHtml(first.parsed.time)}</strong></div>
                        <div><span>Última marcación</span><strong>${escapeHtml(last.parsed.time)}</strong></div>
                        <div><span>Tiempo transcurrido</span><strong>${formatDuration(totalMilliseconds)}</strong></div>
                    </div>
                    <div class="attendance-timeline">${timeline}</div>
                </section>
            `;
        }).join('');
    };

    form?.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (searching) {
            return;
        }

        form.classList.add('was-validated');
        const pin = String(employerSelect.value || '').trim();
        const startDate = String(startDateInput.value || '').trim();
        const endDate = String(endDateInput.value || '').trim();
        const employer = employerSelect.selectedOptions[0]?.textContent?.trim() || pin;

        if (!pin || !startDate || !endDate) {
            await notify('Complete los campos obligatorios.');
            return;
        }

        if (startDate > endDate) {
            endDateInput.setCustomValidity('La fecha fin no puede ser anterior a la fecha inicio.');
            endDateInput.reportValidity();
            await notify('La fecha inicio no puede ser mayor que la fecha fin.');
            endDateInput.setCustomValidity('');
            return;
        }

        searching = true;
        searchBtn.disabled = true;
        searchSpinner.classList.remove('d-none');

        try {
            const response = await fetch(window.APP.attendanceReportSearchUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    pin,
                    start_date: startDate,
                    end_date: endDate,
                    _csrf_token: String(document.getElementById('attendanceCsrfToken')?.value || '')
                })
            });
            const result = await response.json();
            if (String(result.code) !== '200') {
                await notify(result.message || 'No fue posible obtener las marcaciones.', 'error');
                return;
            }
            renderResults(result.data || [], { employer, startDate, endDate });
        } catch (error) {
            await notify('Error de comunicacion al consultar las marcaciones.', 'error');
        } finally {
            searching = false;
            searchBtn.disabled = false;
            searchSpinner.classList.add('d-none');
        }
    });

    results.addEventListener('click', (event) => {
        if (event.target.closest('#attendancePrintBtn')) {
            window.print();
        }
    });

    document.addEventListener('DOMContentLoaded', loadEmployers, { once: true });
})();
</script>
