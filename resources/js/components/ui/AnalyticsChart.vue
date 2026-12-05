<script setup>
import { computed } from 'vue';
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  BarElement,
  ArcElement,
  Title,
  Tooltip,
  Legend,
  Filler,
} from 'chart.js';
import { Bar, Doughnut, Line } from 'vue-chartjs';

ChartJS.register(
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  BarElement,
  ArcElement,
  Title,
  Tooltip,
  Legend,
  Filler,
);

const props = defineProps({
  type: {
    type: String,
    required: true,
    validator: (value) => ['line', 'bar', 'doughnut'].includes(value),
  },
  title: {
    type: String,
    required: true,
  },
  subtitle: {
    type: String,
    default: '',
  },
  labels: {
    type: Array,
    required: true,
  },
  datasets: {
    type: Array,
    required: true,
  },
  heightClass: {
    type: String,
    default: 'h-64',
  },
});

const defaultPalette = ['#C77D87', '#292323', '#D9A7A0', '#26966F', '#E5A23B', '#8B7B7B'];

const chartData = computed(() => ({
  labels: props.labels,
  datasets: props.datasets.map((ds, index) => {
    const baseColor = ds.color ?? defaultPalette[index % defaultPalette.length];
    if (props.type === 'doughnut') {
      return {
        label: ds.label,
        data: ds.data,
        backgroundColor: ds.colors ?? defaultPalette,
        borderColor: '#FFFFFF',
        borderWidth: 2,
      };
    }
    return {
      label: ds.label,
      data: ds.data,
      borderColor: baseColor,
      backgroundColor: props.type === 'line' ? `${baseColor}22` : baseColor,
      borderWidth: 2,
      tension: 0.35,
      fill: ds.fill ?? props.type === 'line',
      borderRadius: props.type === 'bar' ? 6 : 0,
      pointRadius: 3,
      pointHoverRadius: 5,
    };
  }),
}));

const lineOptions = computed(() => ({
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: {
      display: props.datasets.length > 1,
      position: 'bottom',
      labels: { boxWidth: 10, font: { family: 'Plus Jakarta Sans', size: 11 }, color: '#726161' },
    },
    tooltip: {
      backgroundColor: '#292323',
      padding: 10,
      titleFont: { family: 'Plus Jakarta Sans', size: 12 },
      bodyFont: { family: 'JetBrains Mono', size: 12 },
    },
  },
  scales: {
    x: {
      grid: { display: false },
      ticks: { color: '#726161', font: { size: 11 } },
    },
    y: {
      grid: { color: '#F3E9E7' },
      ticks: { color: '#726161', font: { size: 11 } },
    },
  },
}));

const barOptions = computed(() => ({
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: {
      display: props.datasets.length > 1,
      position: 'bottom',
      labels: { boxWidth: 10, font: { family: 'Plus Jakarta Sans', size: 11 }, color: '#726161' },
    },
    tooltip: {
      backgroundColor: '#292323',
      padding: 10,
    },
  },
  scales: {
    x: {
      grid: { display: false },
      ticks: { color: '#726161', font: { size: 11 } },
    },
    y: {
      grid: { color: '#F3E9E7' },
      ticks: { color: '#726161', font: { size: 11 } },
    },
  },
}));

const doughnutOptions = computed(() => ({
  responsive: true,
  maintainAspectRatio: false,
  cutout: '66%',
  plugins: {
    legend: {
      position: 'bottom',
      labels: { boxWidth: 10, padding: 14, font: { family: 'Plus Jakarta Sans', size: 11 }, color: '#5C4E4E' },
    },
  },
}));
</script>

<template>
  <div class="rounded-xl bg-white border border-[#F0E4E2] p-5">
    <div class="flex items-start justify-between gap-4 mb-4">
      <div>
        <h3 class="font-serif text-xl font-semibold text-[#292323]">{{ title }}</h3>
        <p v-if="subtitle" class="text-xs text-[#726161] mt-0.5">{{ subtitle }}</p>
      </div>
      <slot name="header-extra" />
    </div>
    <div class="relative w-full" :class="heightClass">
      <Line v-if="type === 'line'" :data="chartData" :options="lineOptions" />
      <Bar v-else-if="type === 'bar'" :data="chartData" :options="barOptions" />
      <Doughnut
        v-else
        :data="chartData"
        :options="doughnutOptions"
      />
    </div>
  </div>
</template>
