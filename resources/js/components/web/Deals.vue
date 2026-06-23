<template>
  <section class="container" style="max-width:1200px;padding:20px; margin: auto;">
    <h3 style="margin-top:20px;font-size:20px">Top Deals & Popular Routes</h3>
    <div class="deals">
      <div class="deal">
        <h4>Melbourne (MEL) → Sydney (SYD)</h4>
        <div>Non-stop · Qantas, Virgin</div>
        <div class="price">From AUD $79</div>
      </div>
      <div class="deal">
        <h4>Melbourne (MEL) → London (LHR)</h4>
        <div>1 stop · Emirates, Qantas</div>
        <div class="price">From AUD $899</div>
      </div>
      <div class="deal">
        <h4>Sydney (SYD) → Colombo (CMB)</h4>
        <div>1 stop · SriLankan, Singapore</div>
        <div class="price">From AUD $599</div>
      </div>
      <div class="deal">
        <h4>Perth (PER) → Kuala Lumpur (KUL)</h4>
        <div>Non-stop · AirAsia</div>
        <div class="price">From AUD $199</div>
      </div>
    </div>
  </section>
</template>

<script>
export default {
  name: "Deals",
  data() {
    return {
      deals: [
        { route: "Melbourne → Sydney", details: "Non-stop · Qantas", price: "AUD $79" },
        { route: "Melbourne → London", details: "1 stop · Emirates", price: "AUD $899" }
      ]
    };
  }
};
</script>
