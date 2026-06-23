<template>
  <section class="seat-page">
    <h2>Select Your Seat</h2>
    <div class="grid grid-6">
      <div
        v-for="seat in seats"
        :key="seat.id"
        :class="['seat', { reserved: seat.reserved, selected: seat.selected }]"
        @click="toggleSeat(seat)"
      >
        {{ seat.number }}
      </div>
    </div>
    <button class="btn btn-primary mt-4" @click="confirmSeats">
      Confirm Seats
    </button>
  </section>
</template>

<script setup>
import { ref } from "vue";

const seats = ref(
  Array.from({ length: 30 }, (_, i) => ({
    id: i + 1,
    number: i + 1,
    reserved: [5, 10, 15, 20].includes(i + 1),
    selected: false,
  }))
);

const toggleSeat = (seat) => {
  if (!seat.reserved) seat.selected = !seat.selected;
};

const confirmSeats = () => {
  const selected = seats.value.filter((s) => s.selected);
  alert(`Selected seats: ${selected.map((s) => s.number).join(", ")}`);
};
</script>
