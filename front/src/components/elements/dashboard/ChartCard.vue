<template>
  <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
    <div class="border-b border-gray-100 px-5 py-4">
      <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
        <div>
          <h3 class="text-lg font-semibold text-gray-900">
            {{ title }}
          </h3>
          <p v-if="subtitle" class="mt-1 text-sm text-gray-500">
            {{ subtitle }}
          </p>
        </div>

        <span
          class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600"
        >
          {{ typeLabel }}
        </span>
      </div>
    </div>

    <div class="p-5">
      <div v-if="!series.length || !hasData" class="py-10 text-center text-sm text-gray-400">
        Nenhum dado disponível para o período selecionado.
      </div>

      <VueApexCharts
        v-else
        :type="apexType"
        :height="height"
        :options="chartOptions"
        :series="series"
      />
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";
import VueApexCharts from "vue3-apexcharts";

/** [FIXED] Real chart card with proper handling for line, bar, horizontal bar and donut. */
const props = defineProps({
  title: { type: String, required: true },
  subtitle: { type: String, default: "" },
  type: { type: String, default: "bar" },
  data: { type: Array, default: () => [] },
  valueType: { type: String, default: "number" },
  height: { type: Number, default: 320 },
});

const normalizedData = computed(() => {
  const list = Array.isArray(props.data) ? props.data : [];

  return list.map((item) => ({
    label: String(item?.label ?? "—"),
    value: Number(item?.value ?? item?.total ?? item?.amount ?? 0),
  }));
});

const hasData = computed(() => normalizedData.value.some((item) => item.value > 0));

const categories = computed(() => normalizedData.value.map((item) => item.label));

const series = computed(() => {
  if (props.type === "donut") {
    return normalizedData.value.map((item) => item.value);
  }

  return [
    {
      name: props.title,
      data: normalizedData.value.map((item) => item.value),
    },
  ];
});

const apexType = computed(() => {
  const map = {
    line: "line",
    bar: "bar",
    bar_horizontal: "bar",
    donut: "donut",
  };

  return map[props.type] || "bar";
});

const typeLabel = computed(() => {
  const map = {
    line: "Linha",
    bar: "Barras",
    bar_horizontal: "Barras",
    donut: "Donut",
  };

  return map[props.type] || "Gráfico";
});

function formatValue(value) {
  if (props.valueType === "currency") {
    return new Intl.NumberFormat("pt-BR", {
      style: "currency",
      currency: "BRL",
    }).format(Number(value || 0));
  }

  if (props.valueType === "currency_per_square_meter") {
    const money = new Intl.NumberFormat("pt-BR", {
      style: "currency",
      currency: "BRL",
    }).format(Number(value || 0));

    return `${money}/m²`;
  }

  if (props.valueType === "percentage") {
    return `${Number(value || 0).toLocaleString("pt-BR", {
      minimumFractionDigits: 0,
      maximumFractionDigits: 2,
    })}%`;
  }

  return Number(value || 0).toLocaleString("pt-BR");
}

const chartOptions = computed(() => {
  const horizontal = props.type === "bar_horizontal";
  const donut = props.type === "donut";

  if (donut) {
    return {
      chart: {
        toolbar: { show: false },
        fontFamily: "inherit",
      },
      labels: categories.value,
      legend: {
        position: "bottom",
        fontSize: "13px",
      },
      dataLabels: {
        enabled: true,
        formatter: (value) => `${Math.round(value)}%`,
      },
      tooltip: {
        y: {
          formatter: (value) => formatValue(value),
        },
      },
      stroke: {
        width: 0,
      },
      plotOptions: {
        pie: {
          donut: {
            size: "58%",
          },
        },
      },
    };
  }

  if (horizontal) {
    return {
      chart: {
        toolbar: { show: false },
        fontFamily: "inherit",
        animations: {
          enabled: true,
        },
      },
      series: series.value,
      xaxis: {
        categories: categories.value,
        labels: {
          formatter: (value) => Number(value || 0).toLocaleString("pt-BR"),
          style: {
            fontSize: "12px",
          },
        },
      },
      yaxis: {
        categories: categories.value,
        labels: {
          show: true,
          maxWidth: 260,
          style: {
            fontSize: "12px",
          },
        },
      },
      tooltip: {
        x: {
          formatter: (_, { dataPointIndex }) => categories.value[dataPointIndex] || "—",
        },
        y: {
          formatter: (value) => formatValue(value),
        },
      },
      dataLabels: {
        enabled: false,
      },
      grid: {
        borderColor: "#E5E7EB",
        strokeDashArray: 4,
      },
      legend: {
        show: false,
      },
      plotOptions: {
        bar: {
          horizontal: true,
          borderRadius: 6,
          barHeight: "55%",
        },
      },
    };
  }

  return {
    chart: {
      toolbar: { show: false },
      fontFamily: "inherit",
      animations: {
        enabled: true,
      },
    },
    stroke: {
      curve: "smooth",
      width: props.type === "line" ? 3 : 0,
    },
    dataLabels: {
      enabled: false,
    },
    xaxis: {
      categories: categories.value,
      labels: {
        style: {
          fontSize: "12px",
        },
      },
    },
    yaxis: {
      labels: {
        formatter: (value) => formatValue(value),
        style: {
          fontSize: "12px",
        },
      },
    },
    tooltip: {
      x: {
        formatter: (_, { dataPointIndex }) => categories.value[dataPointIndex] || "—",
      },
      y: {
        formatter: (value) => formatValue(value),
      },
    },
    grid: {
      borderColor: "#E5E7EB",
      strokeDashArray: 4,
    },
    legend: {
      show: false,
    },
    plotOptions: {
      bar: {
        horizontal: false,
        borderRadius: 6,
        columnWidth: "45%",
      },
    },
    markers: {
      size: props.type === "line" ? 4 : 0,
    },
  };
});
</script>