document.addEventListener("DOMContentLoaded", function () {
  const chartElement = document.querySelector("#chart");
  if (!chartElement) return;

  // Get PHP data from HTML dataset
  const checkInData = JSON.parse(chartElement.dataset.checkins);
  const checkOutData = JSON.parse(chartElement.dataset.checkouts);
  const dates = JSON.parse(chartElement.dataset.dates);

  var options = {
    series: [
      { name: "Check In", data: checkInData },
      { name: "Check Out", data: checkOutData },
    ],
    chart: {
      height: 350,
      type: "line",
      dropShadow: {
        enabled: true,
        color: "#000",
        top: 18,
        left: 7,
        blur: 10,
        opacity: 0.5,
      },
      zoom: { enabled: false },
      toolbar: { show: false },
    },
    colors: ["#0B2447", "#9BB7D4"],
    dataLabels: { enabled: true },
    stroke: { curve: "smooth" },
    title: { text: "Bookings Trend", align: "left" },
    grid: {
      borderColor: "#e7e7e7",
      row: { colors: ["#f3f3f3", "transparent"], opacity: 0.5 },
    },
    markers: { size: 5 },
    xaxis: { categories: dates, title: { text: "Date" } },
    yaxis: { title: { text: "Bookings" }, min: 0 },
    legend: {
      position: "top",
      horizontalAlign: "right",
      floating: true,
      offsetY: -25,
      offsetX: -5,
    },
  };

  var chart = new ApexCharts(chartElement, options);
  chart.render();
});
