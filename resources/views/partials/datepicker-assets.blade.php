{{--
Kalender pop-up bergaya desain (Group 18 "Date").
Pakai flatpickr dari CDN. Tambahkan atribut ke <input>:

data-datepicker : aktifkan kalender
data-mode="range" : pilih rentang tanggal (default: satu tanggal)
data-min="today" : tanggal sebelum hari ini dinonaktifkan
data-min-from="id_input_lain" : tanggal minimal mengikuti input lain
data-autosubmit : form langsung dikirim setelah tanggal dipilih
--}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css">

<style>
    .flatpickr-calendar {
        font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif;
        width: 330px;
        padding: 12px 8px 14px;
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, .8);
        background: linear-gradient(135deg, #f3f6fb 0%, #cfdcf1 100%);
        box-shadow: 0 12px 32px rgba(8, 43, 109, .20);
    }

    .flatpickr-calendar:before,
    .flatpickr-calendar:after {
        display: none;
    }

    .flatpickr-months .flatpickr-month,
    .flatpickr-current-month {
        color: #082B6D;
        fill: #082B6D;
    }

    .flatpickr-current-month .flatpickr-monthDropdown-months,
    .flatpickr-current-month input.cur-year {
        background: #fff;
        color: #082B6D;
        border-radius: 8px;
        font-weight: 500;
        font-size: 13px;
    }

    .flatpickr-months .flatpickr-prev-month svg,
    .flatpickr-months .flatpickr-next-month svg {
        fill: #082B6D;
    }

    span.flatpickr-weekday {
        color: #082B6D;
        font-weight: 600;
        font-size: 11px;
    }

    .flatpickr-day {
        color: #082B6D;
        font-weight: 500;
        font-size: 13px;
        border-radius: 9999px;
        max-width: 38px;
        height: 38px;
        line-height: 38px;
    }

    .flatpickr-day.prevMonthDay,
    .flatpickr-day.nextMonthDay,
    .flatpickr-day.flatpickr-disabled,
    .flatpickr-day.flatpickr-disabled:hover {
        color: rgba(8, 43, 109, .28);
    }

    .flatpickr-day.today {
        border-color: #082B6D;
    }

    .flatpickr-day.selected,
    .flatpickr-day.startRange,
    .flatpickr-day.endRange,
    .flatpickr-day.selected:hover,
    .flatpickr-day.startRange:hover,
    .flatpickr-day.endRange:hover {
        background: #b6cdfb;
        border-color: #b6cdfb;
        color: #082B6D;
    }

    .flatpickr-day.inRange {
        background: #dbe6fb;
        border-color: #dbe6fb;
        box-shadow: -5px 0 0 #dbe6fb, 5px 0 0 #dbe6fb;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
<script>
    document.querySelectorAll('[data-datepicker]').forEach(function (input) {
        const isRange = input.dataset.mode === 'range';

        const picker = flatpickr(input, {
            mode: isRange ? 'range' : 'single',
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: isRange ? 'd/m/Y' : 'd F Y',
            minDate: input.dataset.min || null,
            monthSelectorType: 'dropdown',
            disableMobile: true,
            locale: { firstDayOfWeek: 0, rangeSeparator: ' - ' },
            onChange: function (selectedDates) {
                if (!input.hasAttribute('data-autosubmit') || !input.form) {
                    return;
                }

                // Mode rentang: tunggu sampai tanggal awal dan akhir dipilih.
                if (isRange && selectedDates.length < 2) {
                    return;
                }

                input.form.submit();
            },
        });

        // Tanggal kembali tidak boleh sebelum tanggal pinjam.
        if (input.dataset.minFrom) {
            const source = document.getElementById(input.dataset.minFrom);

            if (source && source._flatpickr) {
                source._flatpickr.config.onChange.push(function (dates) {
                    if (!dates.length) {
                        return;
                    }

                    picker.set('minDate', dates[0]);

                    if (picker.selectedDates[0] && picker.selectedDates[0] < dates[0]) {
                        picker.clear();
                    }
                });
            }
        }
    });
</script>