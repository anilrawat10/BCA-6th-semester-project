document.addEventListener("DOMContentLoaded", function () {

    const chartElement =
        document.getElementById("attendanceChart");

    if (!chartElement) {
        return;
    }


    const data =
        window.studentAttendanceData || [];


    const labels = data.map(function (item) {

        return item.attendance_date;

    });


    const values = data.map(function (item) {

        const total =
            Number(item.total_students || 0);

        const present =
            Number(item.present || 0);

        if (total === 0) {
            return 0;
        }

        return Math.round(
            (present / total) * 100
        );

    });


    new Chart(
        chartElement,
        {
            type: "line",

            data: {

                labels: labels,

                datasets: [

                    {
                        label: "Attendance %",

                        data: values,

                        tension: 0.3,

                        fill: false

                    }

                ]

            },

            options: {

                responsive: true,

                scales: {

                    y: {

                        beginAtZero: true,

                        max: 100,

                        ticks: {

                            callback: function (value) {

                                return value + "%";

                            }

                        }

                    }

                },

                plugins: {

                    legend: {

                        display: true

                    }

                }

            }

        }
    );

});