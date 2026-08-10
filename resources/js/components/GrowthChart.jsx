import React, { useEffect, useRef } from 'react';

export default function GrowthChart({ growthMeasurements }) {
  const chartRef = useRef(null);
  const chartInstanceRef = useRef(null);

  useEffect(() => {
    if (!window.Chart || !chartRef.current) return;

    const ctx = chartRef.current.getContext('2d');

    if (chartInstanceRef.current) {
      chartInstanceRef.current.destroy();
    }

    const sortedData = [...(growthMeasurements || [])].sort((a, b) => a.age_month - b.age_month);

    const labels = sortedData.map(d => `Bln ${d.age_month}`);
    const heightData = sortedData.map(d => d.height_cm);
    const weightData = sortedData.map(d => d.weight_kg);

    // WHO Benchmark curve calculation
    const whoHeightStandard = sortedData.map(d => (50.0 + (d.age_month * 1.65)).toFixed(1));

    chartInstanceRef.current = new window.Chart(ctx, {
      type: 'line',
      data: {
        labels: labels.length > 0 ? labels : ['Bln 1', 'Bln 6', 'Bln 12', 'Bln 18'],
        datasets: [
          {
            label: 'Tinggi Badan Aktual (cm)',
            data: heightData,
            borderColor: '#0d9488',
            backgroundColor: 'rgba(13, 148, 136, 0.1)',
            borderWidth: 3,
            tension: 0.3,
            fill: true,
            yAxisID: 'yHeight',
          },
          {
            label: 'Standar WHO Height (cm)',
            data: whoHeightStandard,
            borderColor: '#94a3b8',
            borderDash: [5, 5],
            borderWidth: 2,
            tension: 0.3,
            fill: false,
            yAxisID: 'yHeight',
          },
          {
            label: 'Berat Badan (kg)',
            data: weightData,
            borderColor: '#6366f1',
            backgroundColor: 'rgba(99, 102, 241, 0.1)',
            borderWidth: 3,
            tension: 0.3,
            fill: false,
            yAxisID: 'yWeight',
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'top',
            labels: { font: { family: 'Inter', weight: 600 } }
          },
          tooltip: {
            mode: 'index',
            intersect: false,
          }
        },
        scales: {
          yHeight: {
            type: 'linear',
            display: true,
            position: 'left',
            title: { display: true, text: 'Tinggi Badan (cm)', font: { family: 'Inter', weight: 600 } },
            grid: { color: '#f1f5f9' }
          },
          yWeight: {
            type: 'linear',
            display: true,
            position: 'right',
            title: { display: true, text: 'Berat Badan (kg)', font: { family: 'Inter', weight: 600 } },
            grid: { drawOnChartArea: false }
          }
        }
      }
    });

    return () => {
      if (chartInstanceRef.current) {
        chartInstanceRef.current.destroy();
      }
    };
  }, [growthMeasurements]);

  return (
    <div style={{ height: '340px', width: '100%' }}>
      <canvas ref={chartRef}></canvas>
    </div>
  );
}
