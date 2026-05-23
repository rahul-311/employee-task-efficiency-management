
    let chart;

    function getDepartmentIdFromURL() {
        const segments = window.location.pathname.split('/');
        return segments[segments.length - 1];
    }

    function getSelectedFilterValues() {
        const days = document.getElementById('dayFilter').value;
        const employeeId = document.getElementById('selected_employee_id').value;
        return { days, employeeId };
    }

    function renderChart(labels, series) {
        if (chart) {
            chart.updateOptions({ labels: labels });
            chart.updateSeries(series);
        } else {
            const options = {
                series: series,
                labels: labels,
                chart: {
                    type: 'polarArea',
                    height: 400,
                    width: '100%',
                },
                stroke: {
                    colors: ['#fff']
                },
                fill: {
                    opacity: 0.8
                },
                legend: {
                    show: true,
                    position: 'bottom',
                    fontSize: '16px',
                    labels: {
                        colors: ['#000']
                    }
                }
            };

            chart = new ApexCharts(document.querySelector("#chart_2"), options);
            chart.render();
        }
    }

    function fetchAndUpdateChart() {
        const departmentId = getDepartmentIdFromURL();
        const { days, employeeId } = getSelectedFilterValues();

        const url = new URL("{{ route('department.analytics.data') }}");
        url.searchParams.append('department_id', departmentId);
        url.searchParams.append('days', days);
        if (employeeId) url.searchParams.append('employee_id', employeeId);

        fetch(url)
            .then(response => response.json())
            .then(data => {
                console.log('Chart Data:', data);
                renderChart(data.labels, data.series);
            })
            .catch(error => {
                console.error('Error fetching chart data:', error);
                alert('Failed to load chart data.');
            });
    }

    // Trigger fetch when either dropdown changes
    document.getElementById('dayFilter').addEventListener('change', fetchAndUpdateChart);
    document.getElementById('selected_employee_id').addEventListener('change', fetchAndUpdateChart);

    // Initial load (optional: default to 30 days with no employee)
    renderChart(@json($labels), @json($series));







        // Toggle specific dropdown
        function toggleDropdown(element) {
            const menu = element.nextElementSibling;
            const icon = element.querySelector('svg');
            menu.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
        }

        // Close all dropdowns when clicking outside
        window.addEventListener('click', function(e) {
            document.querySelectorAll('[data-dropdown-button]').forEach(button => {
                const menu = button.nextElementSibling;
                const icon = button.querySelector('svg');

                if (!button.contains(e.target) && !menu.contains(e.target)) {
                    menu.classList.add('hidden');
                    icon.classList.remove('rotate-180');
                }
            });
        });





    const data = @json($plotData);

    const categories = data.map(d => d.label);
    const minSeries = data.map(d => d.min_time);
    const maxSeries = data.map(d => d.max_time);
    const tooltips = data.map(d => ({
        label: d.label,
        min_task: d.min_task,
        min_time: d.min_time,
        max_task: d.max_task,
        max_time: d.max_time,
    }));

    const options = {
        series: [
            {
                name: 'Lowest Time',
                data: minSeries
            },
            {
                name: 'Highest Time',
                data: maxSeries
            }
        ],
        chart: {
            type: 'line',
            height: Math.max(400, categories.length * 45),
            toolbar: { show: false }
        },
        stroke: {
            curve: 'straight',
            width: 2
        },
        markers: {
            size: 6,
            strokeWidth: 3,
            hover: {
                size: 9
            }
        },
        xaxis: {
            title: { text: 'Time (hours)' },
            labels: { formatter: val => `${val}h` }
        },
        yaxis: {
            categories: categories,
            title: { text: 'Employee - Client' },
            labels: { style: { fontSize: '13px' } }
        },
        tooltip: {
            custom: function({ seriesIndex, dataPointIndex }) {
                const d = tooltips[dataPointIndex];
                if (!d) return '';
                return `
                    <b>${d.label}</b><br>
                    ${seriesIndex === 0
                        ? `🔻 ${d.min_task} (${d.min_time} hrs)`
                        : `🔺 ${d.max_task} (${d.max_time} hrs)`}`;
            }
        },
        colors: ['#3B82F6', '#F97316'],
        legend: {
            position: 'top',
            horizontalAlign: 'left'
        }
    };

    new ApexCharts(document.querySelector("#chart_1"), options).render();




     function fetchFilteredAnalytics() {
        const clientId1 = document.getElementById('client_select1').value;
        const mainTaskId1 = document.getElementById('main_task_select_client1').value;
        const employeeId1 = document.getElementById('employee_select_client1').value;
        const days1 = document.getElementById('days_select_client1').value;

        const segments = window.location.pathname.split('/');


        fetch("{{ route('department.analytics.filter') }}", {
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                department_id: segments[segments.length - 1],
                client_id: clientId1,
                main_task_id: mainTaskId1,
                employee_id: employeeId1,
                days: days1
            })
        })
        .then(res => res.json())
        .then(response => {
            updateChart(response.plotData);
        });
    }

    function updateChart(data) {
        const categories = data.map(d => d.label);
        const minSeries = data.map(d => d.min_time);
        const maxSeries = data.map(d => d.max_time);
        const tooltips = data.map(d => ({
            label: d.label,
            min_task: d.min_task,
            min_time: d.min_time,
            max_task: d.max_task,
            max_time: d.max_time,
        }));

        const newOptions = {
            series: [
                { name: 'Lowest Time', data: minSeries },
                { name: 'Highest Time', data: maxSeries }
            ],
            chart: {
                type: 'line',
                height: Math.max(400, categories.length * 45),
                toolbar: { show: false }
            },
            stroke: { curve: 'straight', width: 2 },
            markers: { size: 6, strokeWidth: 3, hover: { size: 9 } },
            xaxis: {
                title: { text: 'Time (hours)' },
                labels: { formatter: val => `${val}h` }
            },
            yaxis: {
                categories: categories,
                title: { text: 'Employee - Client' },
                labels: { style: { fontSize: '13px' } }
            },
            tooltip: {
                custom: function({ seriesIndex, dataPointIndex }) {
                    const d = tooltips[dataPointIndex];
                    if (!d) return '';
                    return `
                        <b>${d.label}</b><br>
                        ${seriesIndex === 0
                            ? `🔻 ${d.min_task} (${d.min_time} hrs)`
                            : `🔺 ${d.max_task} (${d.max_time} hrs)`}`;
                }
            },
            colors: ['#3B82F6', '#F97316'],
            legend: { position: 'top', horizontalAlign: 'left' }
        };

        document.querySelector("#chart_1").innerHTML = "";
        new ApexCharts(document.querySelector("#chart_1"), newOptions).render();
    }

    // Attach change listener to all filters
    document.querySelectorAll('#client_select1, #main_task_select_client1, #employee_select_client1, #days_select_client1')
        .forEach(select => {
            select.addEventListener('change', fetchFilteredAnalytics);
        });





        document.getElementById('main_task_select').addEventListener('change', fetchFilteredTasks);
        document.getElementById('days_select').addEventListener('change', fetchFilteredTasks);
        document.getElementById('employee_select').addEventListener('change', fetchFilteredTasks);

        function fetchFilteredTasks() {
            const taskId = document.getElementById('main_task_select').value;
            const days = document.getElementById('days_select').value;
            const employeeId = document.getElementById('employee_select').value;

            // Only proceed if at least one of them is selected
            if (!taskId && !days && !employeeId) return;

            const url = `/fetch-tasks?main_task_id=${taskId ?? ''}&days=${days ?? ''}&employee_id=${employeeId ?? ''}`;

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    const tbody = document.querySelector('tbody');
                    tbody.innerHTML = '';

                    if (data.tasks.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="5" class="text-center p-4 text-gray-500">No records found.</td></tr>';
                        return;
                    }

                    data.tasks.forEach(task => {
                        task.subtasks.forEach(subtask => {
                            const row = document.createElement('tr');
                            row.className = 'hover:bg-gray-50 border-b border-gray-200';

                            row.innerHTML = `
                                <td class="p-3">
                                    <div class="border border-gray-200 shadow-sm p-1 rounded-md">
                                        <img src="/storage/clients/${task.client_logo}" class="w-12 h-10 object-contain rounded-lg">
                                    </div>
                                </td>
                                <td class="p-3 text-xs font-semibold text-gray-800/80">${task.main_task_name}</td>
                                <td class="p-3 text-xs font-semibold text-gray-800/80 break-words max-w-xs">${subtask.comment}</td>
                                <td class="p-3 text-center">
                                    <span class="inline-block px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">${subtask.status}</span>
                                </td>
                                <td class="p-3 text-xs font-semibold text-gray-800/80">${Math.floor(subtask.time_spent / 60)}h ${subtask.time_spent % 60}m</td>
                            `;

                            tbody.appendChild(row);
                        });
                    });
                });
        }




         document.addEventListener('DOMContentLoaded', function () {
        const clientSelect = document.getElementById('client_select');
        const mainTaskSelect = document.getElementById('main_task_select_client');
        const employeeSelect = document.getElementById('employee_select_client');
        const daysSelect = document.getElementById('days_select_client');

        const allFilters = [clientSelect, mainTaskSelect, employeeSelect, daysSelect];

        allFilters.forEach(select => {
            select.addEventListener('change', fetchFilteredTasks);
        });

        function fetchFilteredTasks() {
            const clientId = clientSelect.value;
            const mainTaskId = mainTaskSelect.value;
            const employeeId = employeeSelect.value;
            const days = daysSelect.value;
            const departmentId = getDepartmentIdFromURL(); // ✅ get department ID from URL

            fetch(`/filter-client-tasks/${departmentId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    client_id: clientId,
                    main_task_id: mainTaskId,
                    employee_id: employeeId,
                    days: days
                })
            })
            .then(res => res.text())
            .then(html => {
                document.getElementById('task_table_body').innerHTML = html;
            })
            .catch(error => {
                console.error('Error fetching filtered tasks:', error);
            });
        }
    });


