<template>
<section class="subscribe-footer">
  <div class="container">
    <div class="row">
      <div class="col service-left">
        <ul>
          <li>
            <div class="service-box">
              <div class="icon">📞</div>
              <div class="detail">
                <h5>Call us</h5>
                <p>+61 390282826</p>
              </div>
            </div>
          </li>
          <li>
            <div class="service-box">
              <div class="icon">📧</div>
              <div class="detail">
                <h5>Email us</h5>
                <p>booking@sabretrips.com</p>
              </div>
            </div>
          </li>
          <li>
            <div class="service-box">
              <div class="icon">📰</div>
              <div class="detail">
                <h5>Newsletter</h5>
                <p>Get latest fare deals</p>
              </div>
            </div>
          </li>
        </ul>
      </div>
      <div class="col service-right">
        <div class="signfomup">
          <input type="email" id="newsletterEmail" placeholder="Enter your email" required>
          <button type="button" onclick="subscribeNewsletter()">Subscribe</button>
          <p id="newsletterMsg"></p>
        </div>
      </div>
    </div>
  </div>
</section>
</template>

<script>
export default {
  name: "Subscribe",
  data() { return { email:"", msg:"" }; },
  methods: {
    subscribe() {
      if (!this.email.includes("@")) this.msg="❌ Invalid email";
      else { this.msg="✅ Subscribed!"; this.email=""; }
    }
  }
};
</script>
