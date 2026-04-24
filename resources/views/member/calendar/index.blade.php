<x-member-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('ui.calendar.member_title') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Legend -->
            <div class="mb-4 flex items-center gap-6 bg-white p-4 rounded-lg shadow-sm">
                <span class="text-sm font-medium text-gray-700">{{ __('ui.common.color_legend') }}:</span>
                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-cyan-500"></span><span class="text-sm text-gray-600">{{ __('ui.statuses.scheduled') }}</span></span>
                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-green-500"></span><span class="text-sm text-gray-600">{{ __('ui.statuses.completed') }}</span></span>
                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-red-500"></span><span class="text-sm text-gray-600">{{ __('ui.statuses.cancelled') }}</span></span>
            </div>

            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <div id="calendar"></div>
            </div>
        </div>
    </div>

    @push('scripts')
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: '{{ app()->getLocale() }}',
                direction: '{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,listWeek'
                },
                buttonText: {
                    today: @json(__('ui.calendar.today')),
                    month: @json(__('ui.calendar.month')),
                    week: @json(__('ui.calendar.week')),
                    list: @json(__('ui.calendar.list'))
                },
                events: function(info, successCallback, failureCallback) {
                    fetch('{{ route("member.calendar.events") }}?start=' + info.startStr + '&end=' + info.endStr)
                        .then(function(response) { return response.json(); })
                        .then(function(data) { successCallback(data); })
                        .catch(function(error) { failureCallback(error); });
                },
                eventClick: function(info) {
                    if (info.event.url) {
                        info.jsEvent.preventDefault();
                        window.location.href = info.event.url;
                    }
                },
                eventDidMount: function(info) {
                    var props = info.event.extendedProps;
                    var statusLabels = {
                        scheduled: @json(__('ui.statuses.scheduled')),
                        completed: @json(__('ui.statuses.completed')),
                        cancelled: @json(__('ui.statuses.cancelled'))
                    };
                    info.el.title = info.event.title +
                        '\n' + @json(__('ui.common.coach')) + ': ' + props.coach +
                        '\n' + @json(__('ui.common.program')) + ': ' + props.program +
                        '\n' + @json(__('ui.common.status')) + ': ' + (statusLabels[props.status] || props.status);
                },
                height: 'auto',
                dayMaxEvents: 3,
                moreLinkText: @json(__('ui.calendar.more')),
                noEventsText: @json(__('ui.calendar.no_events'))
            });
            calendar.render();
        });
    </script>
    @endpush
</x-member-layout>
