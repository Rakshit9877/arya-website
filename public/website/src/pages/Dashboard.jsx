import Chart from 'react-apexcharts'

export default function Dashboard() {
  const chartOptions = {
    chart: { type: 'line', toolbar: { show: false } },
    xaxis: { categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May'] },
  }
  const chartSeries = [{ name: 'Sales', data: [30, 40, 25, 50, 70] }]

  return (
    <div className="p-6 grid md:grid-cols-2 gap-6">
      <div className="bg-white shadow rounded-2xl p-6">
        <h2 className="text-xl font-bold mb-4">Monthly Sales</h2>
        <Chart options={chartOptions} series={chartSeries} type="line" height={300} />
      </div>
    </div>
  )
}