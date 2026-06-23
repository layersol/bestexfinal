<template>
  <aside class="filters bg-white shadow-md p-4 rounded-2xl space-y-6">
    <!-- Quick sort options -->
    <div>
      <h3 class="text-lg font-semibold mb-2">Sort by</h3>
      <div class="flex gap-2">
        <button
          v-for="opt in quickOptions"
          :key="opt.id"
          @click="filters.sortBy = opt.id"
          class="px-3 py-1 rounded-lg border"
          :class="filters.sortBy === opt.id ? 'bg-blue-500 text-white border-blue-500' : 'bg-white text-gray-600 border-gray-300'"
        >
          {{ opt.label }}
        </button>
      </div>
    </div>

    <!-- Price Range -->
    <div>
      <h3 class="text-lg font-semibold mb-2">Price Range</h3>
      <div class="relative h-2 bg-gray-200 rounded-full mb-3">
        <div class="absolute bg-blue-500 h-2 rounded-full" :style="priceRangeStyle"></div>
      </div>
      <div class="flex gap-2">
        <input type="number" v-model.number="filters.price.min" @input="normalizePrice('min')" class="w-20 border rounded p-1" />
        <span>-</span>
        <input type="number" v-model.number="filters.price.max" @input="normalizePrice('max')" class="w-20 border rounded p-1" />
      </div>
    </div>

    <!-- Stops -->
    <div>
      <h3 class="text-lg font-semibold mb-2">Stops</h3>
      <div v-for="(label, idx) in stopLabels" :key="idx" class="flex items-center gap-2">
        <input type="checkbox" :checked="filters.stops.has(idx)" @change="toggleStop(idx)" />
        <span>{{ label }}</span>
      </div>
    </div>

    <!-- Airlines -->
    <div>
      <h3 class="text-lg font-semibold mb-2">Airlines</h3>
      <button class="text-sm text-blue-600 mb-2" @click="selectAllAirlines">Select All</button>
      <div v-for="airline in airlines" :key="airline.code" class="flex items-center gap-2">
        <input type="checkbox" v-model="filters.airlines" :value="airline.code" />
        <span>{{ airline.name }}</span>
      </div>
    </div>

    <!-- Departure & Arrival Time -->
    <div>
      <h3 class="text-lg font-semibold mb-2">Departure Time</h3>
      <input type="time" v-model="departureTimeFrom" /> -
      <input type="time" v-model="departureTimeTo" />
    </div>

    <div>
      <h3 class="text-lg font-semibold mb-2">Arrival Time</h3>
      <input type="time" v-model="arrivalTimeFrom" /> -
      <input type="time" v-model="arrivalTimeTo" />
    </div>

    <!-- Reset -->
    <div>
      <button @click="reset" class="w-full py-2 rounded-xl bg-red-500 text-white">Reset Filters</button>
    </div>

    <!-- Summary -->
    <div class="mt-4 text-sm text-gray-700">
      {{ summary.matched }} flights found, cheapest from ${{ summary.cheapest }}
    </div>
  </aside>
</template>

<script setup>
import { ref, reactive, computed, watch } from 'vue'

const filters = reactive({
  sortBy: 'best',
  price: { min: 50, max: 1200 },
  stops: new Set(),
  airlines: [],
  departure: { from: '00:00', to: '23:59' },
  arrival: { from: '00:00', to: '23:59' },
})

const stopLabels = ['Non-stop', '1 stop', '2+ stops']
const quickOptions = [
  { id: 'cheapest', label: 'Cheapest' },
  { id: 'earliest', label: 'Earliest depart' },
  { id: 'shortest', label: 'Shortest' },
]

const airlines = ref([
  { code: 'PK', name: 'PIA' },
  { code: 'EK', name: 'Emirates' },
  { code: 'QR', name: 'Qatar Airways' },
  { code: 'EY', name: 'Etihad' },
])

const priceBounds = { min: 50, max: 1200 }

const summary = computed(() => ({
  matched: Math.floor(800 * Math.random()),
  cheapest: Math.floor(filters.price.min + Math.random() * (filters.price.max - filters.price.min)),
}))

const priceRangeStyle = computed(() => {
  const left = ((filters.price.min - priceBounds.min) / (priceBounds.max - priceBounds.min)) * 100
  const right = 100 - ((filters.price.max - priceBounds.min) / (priceBounds.max - priceBounds.min)) * 100
  return { left: `${left}%`, right: `${right}%`, position: 'absolute' }
})

function normalizePrice(which) {
  if (which === 'min' && filters.price.min > filters.price.max - 10) filters.price.min = filters.price.max - 10
  if (which === 'max' && filters.price.max < filters.price.min + 10) filters.price.max = filters.price.min + 10
}

function toggleStop(idx) {
  if (filters.stops.has(idx)) filters.stops.delete(idx)
  else filters.stops.add(idx)
}

function selectAllAirlines() {
  filters.airlines = airlines.value.map(a => a.code)
}

// Time watchers
const departureTimeFrom = ref(filters.departure.from)
const departureTimeTo = ref(filters.departure.to)
const arrivalTimeFrom = ref(filters.arrival.from)
const arrivalTimeTo = ref(filters.arrival.to)

watch([departureTimeFrom, departureTimeTo], ([from, to]) => {
  filters.departure.from = from
  filters.departure.to = to
})
watch([arrivalTimeFrom, arrivalTimeTo], ([from, to]) => {
  filters.arrival.from = from
  filters.arrival.to = to
})

function reset() {
  filters.price.min = 50
  filters.price.max = 1200
  filters.airlines = []
  filters.stops.clear()
  filters.departure = { from: '00:00', to: '23:59' }
  filters.arrival = { from: '00:00', to: '23:59' }
}
</script>

<style scoped>
.filters {
  width: 280px;
}
</style>
