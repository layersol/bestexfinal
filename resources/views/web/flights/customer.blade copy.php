@extends('web.layouts.app')
@section('title', 'Flight details and Passenger information')

@section('content')

<!-- =================== FEATURE BOXES =================== -->
<section class="py-5 bg-light ">
   <div class="container">
      <style>
         /* Global Styles */


         .dob-invalid select {
            border-color: red !important;
            position: relative;
         }

         .dob-invalid select:hover::after {
            content: attr(data-tooltip);
            position: absolute;
            top: -30px;
            /* adjust above the select */
            left: 0;
            background: red;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8em;
            white-space: nowrap;
            z-index: 1000;
         }



         /* Card Styles */
         .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            padding: 25px;
            transition: all 0.3s ease;
         }

         .card:hover {
            transform: translateY(-2px);
         }

         /* Traveller Section */
         .traveller-header {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 15px;
         }

         .traveller-section h4 {
            margin-top: 15px;
            font-size: 16px;
            font-weight: 600;
            color: #000000ff;
         }

         .form-group {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 15px;
         }

         .form-group input,
         .form-group select {
            flex: 1;
            min-width: 140px;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            background: #fafafa;
            transition: all 0.2s;
         }

         .form-group input:focus,
         .form-group select:focus {
            border-color: #007bff;
            outline: none;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
         }

         /* Right Summary Section */
         .summary-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
         }

         .summary-header .timer {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #333;
            font-weight: 600;
            font-size: 15px;
         }

         .timer span {
            color: red;
         }

         .flight-box {
            background: #007bff;
            border-radius: 10px;
            padding: 20px;
            color: white;
            text-align: center;
         }

         .flight-box img {
            width: 70px;
            margin-bottom: 10px;
         }

         .flight-box h4 {
            font-size: 18px;
            font-weight: 600;
            margin: 10px 0;
         }

         .flight-box p {
            font-size: 13px;
            margin: 4px 0;
         }

         .flight-info {
            display: flex;
            justify-content: space-around;
            border-top: 1px solid rgba(255, 255, 255, 0.3);
            margin-top: 10px;
            padding-top: 10px;
            font-size: 13px;
         }

         .price-card {
            background: #f8f9fa;
            margin-top: 20px;
            padding: 15px;
            border-radius: 8px;
            font-size: 14px;
         }

         .price-card input {
            width: 100%;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
            margin-top: 5px;
         }

         .price-card strong {
            color: #007bff;
         }

         .sticky-top-sidebar {
            position: -webkit-sticky;
            position: sticky;
            top: 90px;
            z-index: 1020;
         }

         /* Responsive Layout */
         @media (max-width: 992px) {
            .container {
               grid-template-columns: 1fr;
            }
         }

         @media (max-width: 600px) {
            body {
               padding: 10px;
            }

            .card {
               padding: 15px;
            }

            .form-group {
               flex-direction: column;
               gap: 10px;
            }

            .flight-box {
               padding: 15px;
            }

            .flight-info {
               flex-direction: column;
               gap: 5px;
            }

            .summary-header {
               flex-direction: column;
               align-items: flex-start;
               gap: 5px;
            }
         }
      </style>
      <div class="row">
         <div class="col-lg-8">
            <form action="{{ route('flights.booking.confirmed') }}" method="POST">
               @csrf

               <div class="card traveller-section">
                  <div class="traveller-header">Travellers Information</div>
                  <?php
                  $query = session('queryParams');
                  $adults = $query['passengers']['ADT'];
                  $Child = $query['passengers']['CHD'];
                  $INFANT = $query['passengers']['INF'];




                  ?>
                  <?php
                  if ($adults > 0) {
                     for ($i = 0; $i < $adults; $i++) { ?>


                        <?php
                        $passanger = "Adults";
                        ?>
                        <!-- ================= Adults Information FORM ================= -->
                        @include('web.flights.partials.passenger')

                     <?php
                     }
                  }
                  if ($Child > 0) {
                     for ($i = 0; $i < $Child; $i++) {
                     ?>
                        <?php
                        $passanger = "Child";
                        ?>

                        <!-- ================= Child Information FORM ================= -->
                        @include('web.flights.partials.passenger')




                     <?php
                     }
                  }
                  if ($INFANT > 0) {
                     for ($i = 0; $i < $INFANT; $i++) {
                     ?>

                        <div class="traveller-form">
                           <h4>Infant {{ $i + 1 }}</h4>
                           <div class="form-group">
                              <select class="form-control" name="title[]" required>
                                 <option value="Mr">Mr</option>
                                 <option value="Ms">Ms</option>
                                 <option value="Mrs">Mrs</option>
                              </select>
                              <input type="text" class="form-control" name="firstname[]" placeholder="First Name" required>
                              <input type="text" class="form-control" name="lastname[]" placeholder="Last Name" required>
                           </div>
                           <div class="row mt-1 g-2">
                              <div class="col-md-6">
                                 <div class="form-floating">
                                    <select id="t-nationality-1" class="form-select nationality" name="nationality[]" required>
                                       <option value=""> Select</option>
                                       <option value="AF">Afghanistan</option>
                                       <option value="AX">Aland Islands</option>
                                       <option value="AL">Albania</option>
                                       <option value="DZ">Algeria</option>
                                       <option value="AS">American Samoa</option>
                                       <option value="AD">Andorra</option>
                                       <option value="AO">Angola</option>
                                       <option value="AI">Anguilla</option>
                                       <option value="AQ">Antarctica</option>
                                       <option value="AG">Antigua and Barbuda</option>
                                       <option value="AR">Argentina</option>
                                       <option value="AM">Armenia</option>
                                       <option value="AW">Aruba</option>
                                       <option value="AU">Australia</option>
                                       <option value="AT">Austria</option>
                                       <option value="AZ">Azerbaijan</option>
                                       <option value="BS">Bahamas</option>
                                       <option value="BH">Bahrain</option>
                                       <option value="BD">Bangladesh</option>
                                       <option value="BB">Barbados</option>
                                       <option value="BY">Belarus</option>
                                       <option value="BE">Belgium</option>
                                       <option value="BZ">Belize</option>
                                       <option value="BJ">Benin</option>
                                       <option value="BM">Bermuda</option>
                                       <option value="BT">Bhutan</option>
                                       <option value="BO">Bolivia, Plurinational State of</option>
                                       <option value="BQ">Bonaire, Sint Eustatius and Saba</option>
                                       <option value="BA">Bosnia and Herzegovina</option>
                                       <option value="BW">Botswana</option>
                                       <option value="BV">Bouvet Island</option>
                                       <option value="BR">Brazil</option>
                                       <option value="IO">British Indian Ocean Territory</option>
                                       <option value="BN">Brunei Darussalam</option>
                                       <option value="BG">Bulgaria</option>
                                       <option value="BF">Burkina Faso</option>
                                       <option value="BI">Burundi</option>
                                       <option value="KH">Cambodia</option>
                                       <option value="CM">Cameroon</option>
                                       <option value="CA">Canada</option>
                                       <option value="CV">Cape Verde</option>
                                       <option value="KY">Cayman Islands</option>
                                       <option value="CF">Central African Republic</option>
                                       <option value="TD">Chad</option>
                                       <option value="CL">Chile</option>
                                       <option value="CN">China</option>
                                       <option value="CX">Christmas Island</option>
                                       <option value="CC">Cocos (Keeling) Islands</option>
                                       <option value="CO">Colombia</option>
                                       <option value="KM">Comoros</option>
                                       <option value="CG">Congo</option>
                                       <option value="CD">Congo, the Democratic Republic of the</option>
                                       <option value="CK">Cook Islands</option>
                                       <option value="CR">Costa Rica</option>
                                       <option value="CI">Cote d'Ivoire</option>
                                       <option value="HR">Croatia</option>
                                       <option value="CU">Cuba</option>
                                       <option value="CW">Curacao</option>
                                       <option value="CY">Cyprus</option>
                                       <option value="CZ">Czech Republic</option>
                                       <option value="DK">Denmark</option>
                                       <option value="DJ">Djibouti</option>
                                       <option value="DM">Dominica</option>
                                       <option value="DO">Dominican Republic</option>
                                       <option value="EC">Ecuador</option>
                                       <option value="EG">Egypt</option>
                                       <option value="SV">El Salvador</option>
                                       <option value="GQ">Equatorial Guinea</option>
                                       <option value="ER">Eritrea</option>
                                       <option value="EE">Estonia</option>
                                       <option value="ET">Ethiopia</option>
                                       <option value="FK">Falkland Islands (Malvinas)</option>
                                       <option value="FO">Faroe Islands</option>
                                       <option value="FJ">Fiji</option>
                                       <option value="FI">Finland</option>
                                       <option value="FR">France</option>
                                       <option value="GF">French Guiana</option>
                                       <option value="PF">French Polynesia</option>
                                       <option value="TF">French Southern Territories</option>
                                       <option value="GA">Gabon</option>
                                       <option value="GM">Gambia</option>
                                       <option value="GE">Georgia</option>
                                       <option value="DE">Germany</option>
                                       <option value="GH">Ghana</option>
                                       <option value="GI">Gibraltar</option>
                                       <option value="GR">Greece</option>
                                       <option value="GL">Greenland</option>
                                       <option value="GD">Grenada</option>
                                       <option value="GP">Guadeloupe</option>
                                       <option value="GU">Guam</option>
                                       <option value="GT">Guatemala</option>
                                       <option value="GG">Guernsey</option>
                                       <option value="GN">Guinea</option>
                                       <option value="GW">Guinea-Bissau</option>
                                       <option value="GY">Guyana</option>
                                       <option value="HT">Haiti</option>
                                       <option value="HM">Heard Island and McDonald Islands</option>
                                       <option value="VA">Holy See (Vatican City State)</option>
                                       <option value="HN">Honduras</option>
                                       <option value="HK">Hong Kong</option>
                                       <option value="HU">Hungary</option>
                                       <option value="IS">Iceland</option>
                                       <option value="IN">India</option>
                                       <option value="ID">Indonesia</option>
                                       <option value="IR">Iran, Islamic Republic of</option>
                                       <option value="IQ">Iraq</option>
                                       <option value="IE">Ireland</option>
                                       <option value="IM">Isle of Man</option>
                                       <option value="IL">Israel</option>
                                       <option value="IT">Italy</option>
                                       <option value="JM">Jamaica</option>
                                       <option value="JP">Japan</option>
                                       <option value="JE">Jersey</option>
                                       <option value="JO">Jordan</option>
                                       <option value="KZ">Kazakhstan</option>
                                       <option value="KE">Kenya</option>
                                       <option value="KI">Kiribati</option>
                                       <option value="KP">Korea, Democratic People's Republic of</option>
                                       <option value="KR">Korea, Republic of</option>
                                       <option value="KW">Kuwait</option>
                                       <option value="KG">Kyrgyzstan</option>
                                       <option value="LA">Lao People's Democratic Republic</option>
                                       <option value="LV">Latvia</option>
                                       <option value="LB">Lebanon</option>
                                       <option value="LS">Lesotho</option>
                                       <option value="LR">Liberia</option>
                                       <option value="LY">Libya</option>
                                       <option value="LI">Liechtenstein</option>
                                       <option value="LT">Lithuania</option>
                                       <option value="LU">Luxembourg</option>
                                       <option value="MO">Macao</option>
                                       <option value="MK">Macedonia, the former Yugoslav Republic of</option>
                                       <option value="MG">Madagascar</option>
                                       <option value="MW">Malawi</option>
                                       <option value="MY">Malaysia</option>
                                       <option value="MV">Maldives</option>
                                       <option value="ML">Mali</option>
                                       <option value="MT">Malta</option>
                                       <option value="MH">Marshall Islands</option>
                                       <option value="MQ">Martinique</option>
                                       <option value="MR">Mauritania</option>
                                       <option value="MU">Mauritius</option>
                                       <option value="YT">Mayotte</option>
                                       <option value="MX">Mexico</option>
                                       <option value="FM">Micronesia, Federated States of</option>
                                       <option value="MD">Moldova, Republic of</option>
                                       <option value="MC">Monaco</option>
                                       <option value="MN">Mongolia</option>
                                       <option value="ME">Montenegro</option>
                                       <option value="MS">Montserrat</option>
                                       <option value="MA">Morocco</option>
                                       <option value="MZ">Mozambique</option>
                                       <option value="MM">Myanmar</option>
                                       <option value="NA">Namibia</option>
                                       <option value="NR">Nauru</option>
                                       <option value="NP">Nepal</option>
                                       <option value="NL">Netherlands</option>
                                       <option value="NC">New Caledonia</option>
                                       <option value="NZ">New Zealand</option>
                                       <option value="NI">Nicaragua</option>
                                       <option value="NE">Niger</option>
                                       <option value="NG">Nigeria</option>
                                       <option value="NU">Niue</option>
                                       <option value="NF">Norfolk Island</option>
                                       <option value="MP">Northern Mariana Islands</option>
                                       <option value="NO">Norway</option>
                                       <option value="OM">Oman</option>
                                       <option value="PK">Pakistan</option>
                                       <option value="PW">Palau</option>
                                       <option value="PS">Palestinian Territory, Occupied</option>
                                       <option value="PA">Panama</option>
                                       <option value="PG">Papua New Guinea</option>
                                       <option value="PY">Paraguay</option>
                                       <option value="PE">Peru</option>
                                       <option value="PH">Philippines</option>
                                       <option value="PN">Pitcairn</option>
                                       <option value="PL">Poland</option>
                                       <option value="PT">Portugal</option>
                                       <option value="PR">Puerto Rico</option>
                                       <option value="QA">Qatar</option>
                                       <option value="RE">Reunion</option>
                                       <option value="RO">Romania</option>
                                       <option value="RU">Russian Federation</option>
                                       <option value="RW">Rwanda</option>
                                       <option value="BL">Saint Barthelemy</option>
                                       <option value="SH">Saint Helena, Ascension and Tristan da Cunha</option>
                                       <option value="KN">Saint Kitts and Nevis</option>
                                       <option value="LC">Saint Lucia</option>
                                       <option value="MF">Saint Martin (French part)</option>
                                       <option value="PM">Saint Pierre and Miquelon</option>
                                       <option value="VC">Saint Vincent and the Grenadines</option>
                                       <option value="WS">Samoa</option>
                                       <option value="SM">San Marino</option>
                                       <option value="ST">Sao Tome and Principe</option>
                                       <option value="SA">Saudi Arabia</option>
                                       <option value="SN">Senegal</option>
                                       <option value="RS">Serbia</option>
                                       <option value="SC">Seychelles</option>
                                       <option value="SL">Sierra Leone</option>
                                       <option value="SG">Singapore</option>
                                       <option value="SX">Sint Maarten (Dutch part)</option>
                                       <option value="SK">Slovakia</option>
                                       <option value="SI">Slovenia</option>
                                       <option value="SB">Solomon Islands</option>
                                       <option value="SO">Somalia</option>
                                       <option value="ZA">South Africa</option>
                                       <option value="GS">South Georgia and the South Sandwich Islands</option>
                                       <option value="SS">South Sudan</option>
                                       <option value="ES">Spain</option>
                                       <option value="LK">Sri Lanka</option>
                                       <option value="SD">Sudan</option>
                                       <option value="SR">Suriname</option>
                                       <option value="SJ">Svalbard and Jan Mayen</option>
                                       <option value="SZ">Swaziland</option>
                                       <option value="SE">Sweden</option>
                                       <option value="CH">Switzerland</option>
                                       <option value="SY">Syrian Arab Republic</option>
                                       <option value="TW">Taiwan, Province of China</option>
                                       <option value="TJ">Tajikistan</option>
                                       <option value="TZ">Tanzania, United Republic of</option>
                                       <option value="TH">Thailand</option>
                                       <option value="TL">Timor-Leste</option>
                                       <option value="TG">Togo</option>
                                       <option value="TK">Tokelau</option>
                                       <option value="TO">Tonga</option>
                                       <option value="TT">Trinidad and Tobago</option>
                                       <option value="TN">Tunisia</option>
                                       <option value="TR">Turkey</option>
                                       <option value="TM">Turkmenistan</option>
                                       <option value="TC">Turks and Caicos Islands</option>
                                       <option value="TV">Tuvalu</option>
                                       <option value="UG">Uganda</option>
                                       <option value="UA">Ukraine</option>
                                       <option value="AE">United Arab Emirates</option>
                                       <option value="GB">United Kingdom</option>
                                       <option value="US">United States</option>
                                       <option value="UM">United States Minor Outlying Islands</option>
                                       <option value="UY">Uruguay</option>
                                       <option value="UZ">Uzbekistan</option>
                                       <option value="VU">Vanuatu</option>
                                       <option value="VE">Venezuela, Bolivarian Republic of</option>
                                       <option value="VN">Viet Nam</option>
                                       <option value="VG">Virgin Islands, British</option>
                                       <option value="VI">Virgin Islands, U.S.</option>
                                       <option value="WF">Wallis and Futuna</option>
                                       <option value="EH">Western Sahara</option>
                                       <option value="YE">Yemen</option>
                                       <option value="ZM">Zambia</option>
                                       <option value="ZW">Zimbabwe</option>
                                    </select>
                                    <label class="label-text">Nationality</label>
                                 </div>
                                 <div id="error-t-nationality-1" style="display: none;" class="invalid-feedback">
                                 </div>
                              </div>
                              <div class="col-md-6">
                                 <div class="row g-2">
                                    <div class="col-5">
                                       <div class="form-floating">
                                          <select class="form-select form-select" name="dob_month[]" required>
                                             <!-- <option value="1">Month</option> -->
                                             <option value="01">01 Jan</option>
                                             <option value="02">02 Feb</option>
                                             <option value="03">03 Mar</option>
                                             <option value="04">04 Apr</option>
                                             <option value="05">05 May</option>
                                             <option value="06">06 Jun</option>
                                             <option value="07">07 Jul</option>
                                             <option value="08">08 Aug</option>
                                             <option value="09">09 Sep</option>
                                             <option value="10">10 Oct</option>
                                             <option value="11">11 Nov</option>
                                             <option value="12">12 Dec</option>
                                          </select>
                                          <label class="label-text">Date of Birth</label>
                                       </div>
                                    </div>
                                    <div class="col-3">
                                       <div class="form-floating">
                                          <select name="dob_day[]" class="form-select form-select" required>
                                             <option value="01">01</option>
                                             <option value="02">02</option>
                                             <option value="03">03</option>
                                             <option value="04">04</option>
                                             <option value="05">05</option>
                                             <option value="06">06</option>
                                             <option value="07">07</option>
                                             <option value="08">08</option>
                                             <option value="09">09</option>
                                             <option value="10">10</option>
                                             <option value="11">11</option>
                                             <option value="12">12</option>
                                             <option value="13">13</option>
                                             <option value="14">14</option>
                                             <option value="15">15</option>
                                             <option value="16">16</option>
                                             <option value="17">17</option>
                                             <option value="18">18</option>
                                             <option value="19">19</option>
                                             <option value="20">20</option>
                                             <option value="21">21</option>
                                             <option value="22">22</option>
                                             <option value="23">23</option>
                                             <option value="24">24</option>
                                             <option value="25">25</option>
                                             <option value="26">26</option>
                                             <option value="27">27</option>
                                             <option value="28">28</option>
                                             <option value="29">29</option>
                                             <option value="30">30</option>
                                             <option value="31">31</option>
                                          </select>
                                          <label class="label-text">Day</label>
                                       </div>
                                    </div>
                                    <div class="col-4">
                                       <div class="form-floating">

                                          <select class="form-select form-select" id="{{ $query['passengers']['ADT'] }}<?php echo '_' . $i + 1 ?>" name="dob_year[]" required>
                                             <option value="2025">2025</option>
                                             <option value="2024">2024</option>
                                             <option value="2023">2023</option>
                                             <option value="2022">2022</option>
                                             <option value="2021">2021</option>
                                             <option value="2020">2020</option>
                                             <option value="2019">2019</option>
                                             <option value="2018">2018</option>
                                             <option value="2017">2017</option>
                                             <option value="2016">2016</option>
                                             <option value="2015">2015</option>
                                             <option value="2014">2014</option>
                                             <option value="2013">2013</option>
                                             <option value="2012">2012</option>
                                             <option value="2011">2011</option>
                                             <option value="2010">2010</option>
                                             <option value="2009">2009</option>
                                             <option value="2008">2008</option>
                                             <option value="2007">2007</option>
                                             <option value="2006">2006</option>
                                             <option value="2005">2005</option>
                                             <option value="2004">2004</option>
                                             <option value="2003">2003</option>
                                             <option value="2002">2002</option>
                                             <option value="2001">2001</option>
                                             <option value="2000">2000</option>
                                             <option value="1999">1999</option>
                                             <option value="1998">1998</option>
                                             <option value="1997">1997</option>
                                             <option value="1996">1996</option>
                                             <option value="1995">1995</option>
                                             <option value="1994">1994</option>
                                             <option value="1993">1993</option>
                                             <option value="1992">1992</option>
                                             <option value="1991">1991</option>
                                             <option value="1990">1990</option>
                                             <option value="1989">1989</option>
                                             <option value="1988">1988</option>
                                             <option value="1987">1987</option>
                                             <option value="1986">1986</option>
                                             <option value="1985">1985</option>
                                             <option value="1984" selected="selected">1984</option>
                                             <option value="1983">1983</option>
                                             <option value="1982">1982</option>
                                             <option value="1981">1981</option>
                                             <option value="1980">1980</option>
                                             <option value="1979">1979</option>
                                             <option value="1978">1978</option>
                                             <option value="1977">1977</option>
                                             <option value="1976">1976</option>
                                             <option value="1975">1975</option>
                                             <option value="1974">1974</option>
                                             <option value="1973">1973</option>
                                             <option value="1972">1972</option>
                                             <option value="1971">1971</option>
                                             <option value="1970">1970</option>
                                             <option value="1969">1969</option>
                                             <option value="1968">1968</option>
                                             <option value="1967">1967</option>
                                             <option value="1966">1966</option>
                                             <option value="1965">1965</option>
                                             <option value="1964">1964</option>
                                             <option value="1963">1963</option>
                                             <option value="1962">1962</option>
                                             <option value="1961">1961</option>
                                             <option value="1960">1960</option>
                                             <option value="1959">1959</option>
                                             <option value="1958">1958</option>
                                             <option value="1957">1957</option>
                                             <option value="1956">1956</option>
                                             <option value="1955">1955</option>
                                             <option value="1954">1954</option>
                                             <option value="1953">1953</option>
                                             <option value="1952">1952</option>
                                             <option value="1951">1951</option>
                                             <option value="1950">1950</option>
                                             <option value="1949">1949</option>
                                             <option value="1948">1948</option>
                                             <option value="1947">1947</option>
                                             <option value="1946">1946</option>
                                             <option value="1945">1945</option>
                                             <option value="1944">1944</option>
                                             <option value="1943">1943</option>
                                             <option value="1942">1942</option>
                                             <option value="1941">1941</option>
                                             <option value="1940">1940</option>
                                             <option value="1939">1939</option>
                                             <option value="1938">1938</option>
                                             <option value="1937">1937</option>
                                             <option value="1936">1936</option>
                                             <option value="1935">1935</option>
                                             <option value="1934">1934</option>
                                             <option value="1933">1933</option>
                                             <option value="1932">1932</option>
                                             <option value="1931">1931</option>
                                             <option value="1930">1930</option>
                                             <option value="1929">1929</option>
                                             <option value="1928">1928</option>
                                             <option value="1927">1927</option>
                                             <option value="1926">1926</option>
                                             <option value="1925">1925</option>
                                             <option value="1924">1924</option>
                                             <option value="1923">1923</option>
                                             <option value="1922">1922</option>
                                             <option value="1921">1921</option>
                                             <option value="1920">1920</option>
                                          </select>
                                          <label class="label-text">Year</label>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <hr>
                           <div class="row g-2">
                              <div class="col-md-12">
                                 <p class="m-0 text-end" style="position: absolute; z-index: 99; right: 32px; color: #b2b2b2; margin: 16px !important;"><small><strong>6 - 15 Numbers</strong></small></p>
                                 <div class="form-floating">
                                    <input type="text" id="t-passport-1" name="passport[]" class="form-control" placeholder="Passport or ID Number" value="">
                                    <label class="label-text">Passport or ID Number</label>
                                 </div>
                                 <div id="error-t-passport-1" style="display: none;" class="invalid-feedback">
                                 </div>

                              </div>
                              <div class="col-md-6 mt-3">
                                 <div class="row g-2">
                                    <div class="col-5">
                                       <div class="form-floating">
                                          <select class="form-select form-select" name="passport_issuance_month[]">
                                             <!-- <option value="1">Month</option> -->
                                             <option value="01">01 Jan</option>
                                             <option value="02">02 Feb</option>
                                             <option value="03">03 Mar</option>
                                             <option value="04">04 Apr</option>
                                             <option value="05">05 May</option>
                                             <option value="06">06 Jun</option>
                                             <option value="07">07 Jul</option>
                                             <option value="08">08 Aug</option>
                                             <option value="09">09 Sep</option>
                                             <option value="10">10 Oct</option>
                                             <option value="11">11 Nov</option>
                                             <option value="12">12 Dec</option>
                                          </select>
                                          <label class="label-text"> Issuance Date</label>
                                       </div>
                                    </div>
                                    <div class="col-3">
                                       <div class="form-floating">
                                          <select class="form-select form-select" name="passport_issuance_day[]">
                                             <option value="01">01</option>
                                             <option value="02">02</option>
                                             <option value="03">03</option>
                                             <option value="04">04</option>
                                             <option value="05">05</option>
                                             <option value="06">06</option>
                                             <option value="07">07</option>
                                             <option value="08">08</option>
                                             <option value="09">09</option>
                                             <option value="10">10</option>
                                             <option value="11">11</option>
                                             <option value="12">12</option>
                                             <option value="13">13</option>
                                             <option value="14">14</option>
                                             <option value="15">15</option>
                                             <option value="16">16</option>
                                             <option value="17">17</option>
                                             <option value="18">18</option>
                                             <option value="19">19</option>
                                             <option value="20">20</option>
                                             <option value="21">21</option>
                                             <option value="22">22</option>
                                             <option value="23">23</option>
                                             <option value="24">24</option>
                                             <option value="25">25</option>
                                             <option value="26">26</option>
                                             <option value="27">27</option>
                                             <option value="28">28</option>
                                             <option value="29">29</option>
                                             <option value="30">30</option>
                                             <option value="31">31</option>
                                          </select>
                                          <label class="label-text">Day</label>
                                       </div>
                                    </div>
                                    <div class="col-4">
                                       <div class="form-floating">
                                          <select class="form-select form-select" name="passport_issuance_year[]">
                                             <option value="2025">2025</option>
                                             <option value="2024">2024</option>
                                             <option value="2023">2023</option>
                                             <option value="2022">2022</option>
                                             <option value="2021">2021</option>
                                             <option value="2020" selected="selected">2020</option>
                                             <option value="2019">2019</option>
                                             <option value="2018">2018</option>
                                             <option value="2017">2017</option>
                                             <option value="2016">2016</option>
                                             <option value="2015">2015</option>
                                             <option value="2014">2014</option>
                                             <option value="2013">2013</option>
                                             <option value="2012">2012</option>
                                             <option value="2011">2011</option>
                                             <option value="2010">2010</option>
                                             <option value="2009">2009</option>
                                             <option value="2008">2008</option>
                                             <option value="2007">2007</option>
                                             <option value="2006">2006</option>
                                             <option value="2005">2005</option>
                                             <option value="2004">2004</option>
                                             <option value="2003">2003</option>
                                             <option value="2002">2002</option>
                                             <option value="2001">2001</option>
                                             <option value="2000">2000</option>
                                             <option value="1999">1999</option>
                                             <option value="1998">1998</option>
                                             <option value="1997">1997</option>
                                             <option value="1996">1996</option>
                                             <option value="1995">1995</option>
                                             <option value="1994">1994</option>
                                             <option value="1993">1993</option>
                                             <option value="1992">1992</option>
                                             <option value="1991">1991</option>
                                             <option value="1990">1990</option>
                                             <option value="1989">1989</option>
                                             <option value="1988">1988</option>
                                             <option value="1987">1987</option>
                                             <option value="1986">1986</option>
                                             <option value="1985">1985</option>
                                             <option value="1984">1984</option>
                                             <option value="1983">1983</option>
                                             <option value="1982">1982</option>
                                             <option value="1981">1981</option>
                                             <option value="1980">1980</option>
                                             <option value="1979">1979</option>
                                             <option value="1978">1978</option>
                                             <option value="1977">1977</option>
                                             <option value="1976">1976</option>
                                             <option value="1975">1975</option>
                                             <option value="1974">1974</option>
                                             <option value="1973">1973</option>
                                             <option value="1972">1972</option>
                                             <option value="1971">1971</option>
                                             <option value="1970">1970</option>
                                             <option value="1969">1969</option>
                                             <option value="1968">1968</option>
                                             <option value="1967">1967</option>
                                             <option value="1966">1966</option>
                                             <option value="1965">1965</option>
                                             <option value="1964">1964</option>
                                             <option value="1963">1963</option>
                                             <option value="1962">1962</option>
                                             <option value="1961">1961</option>
                                             <option value="1960">1960</option>
                                             <option value="1959">1959</option>
                                             <option value="1958">1958</option>
                                             <option value="1957">1957</option>
                                             <option value="1956">1956</option>
                                             <option value="1955">1955</option>
                                             <option value="1954">1954</option>
                                             <option value="1953">1953</option>
                                             <option value="1952">1952</option>
                                             <option value="1951">1951</option>
                                             <option value="1950">1950</option>
                                             <option value="1949">1949</option>
                                             <option value="1948">1948</option>
                                             <option value="1947">1947</option>
                                             <option value="1946">1946</option>
                                             <option value="1945">1945</option>
                                             <option value="1944">1944</option>
                                             <option value="1943">1943</option>
                                             <option value="1942">1942</option>
                                             <option value="1941">1941</option>
                                             <option value="1940">1940</option>
                                             <option value="1939">1939</option>
                                             <option value="1938">1938</option>
                                             <option value="1937">1937</option>
                                             <option value="1936">1936</option>
                                             <option value="1935">1935</option>
                                             <option value="1934">1934</option>
                                             <option value="1933">1933</option>
                                             <option value="1932">1932</option>
                                             <option value="1931">1931</option>
                                             <option value="1930">1930</option>
                                             <option value="1929">1929</option>
                                             <option value="1928">1928</option>
                                             <option value="1927">1927</option>
                                             <option value="1926">1926</option>
                                             <option value="1925">1925</option>
                                             <option value="1924">1924</option>
                                             <option value="1923">1923</option>
                                             <option value="1922">1922</option>
                                             <option value="1921">1921</option>
                                             <option value="1920">1920</option>
                                          </select>
                                          <label class="label-text">Year</label>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-md-6 mt-3">
                                 <div class="row g-2">
                                    <div class="col-5">
                                       <div class="form-floating">
                                          <select class="form-select form-select" name="passport_month_expiry[]">
                                             <!-- <option value="1">Month</option> -->
                                             <option value="01">01 Jan</option>
                                             <option value="02">02 Feb</option>
                                             <option value="03">03 Mar</option>
                                             <option value="04">04 Apr</option>
                                             <option value="05">05 May</option>
                                             <option value="06">06 Jun</option>
                                             <option value="07">07 Jul</option>
                                             <option value="08">08 Aug</option>
                                             <option value="09">09 Sep</option>
                                             <option value="10">10 Oct</option>
                                             <option value="11">11 Nov</option>
                                             <option value="12">12 Dec</option>
                                          </select>
                                          <label class="label-text">Expiry Date</label>
                                       </div>
                                    </div>
                                    <div class="col-3">
                                       <div class="form-floating">
                                          <select class="form-select form-select" name="passport_day_expiry[]">
                                             <option value="01">01</option>
                                             <option value="02">02</option>
                                             <option value="03">03</option>
                                             <option value="04">04</option>
                                             <option value="05">05</option>
                                             <option value="06">06</option>
                                             <option value="07">07</option>
                                             <option value="08">08</option>
                                             <option value="09">09</option>
                                             <option value="10">10</option>
                                             <option value="11">11</option>
                                             <option value="12">12</option>
                                             <option value="13">13</option>
                                             <option value="14">14</option>
                                             <option value="15">15</option>
                                             <option value="16">16</option>
                                             <option value="17">17</option>
                                             <option value="18">18</option>
                                             <option value="19">19</option>
                                             <option value="20">20</option>
                                             <option value="21">21</option>
                                             <option value="22">22</option>
                                             <option value="23">23</option>
                                             <option value="24">24</option>
                                             <option value="25">25</option>
                                             <option value="26">26</option>
                                             <option value="27">27</option>
                                             <option value="28">28</option>
                                             <option value="29">29</option>
                                             <option value="30">30</option>
                                             <option value="31">31</option>
                                          </select>
                                          <label class="label-text">Day</label>
                                       </div>
                                    </div>

                                 </div>
                              </div>
                           </div>

                        </div>





                  <?php
                     }
                  }
                  ?>


                  <div class="row g-2">
                     <div class="col-md-6">
                        <div class="">
                           <label class="label-text"><small style="font-size:12px">Email Traveller 1</small></label>
                           <input id="t-email-1" type="text" name="email" class="form-control py-2" placeholder="Email Address" value="" required>
                        </div>
                        <div id="error-t-email-1" style="display: none;" class="invalid-feedback">
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="">
                           <label class="label-text"><small style="font-size:12px">Phone Traveller 1</small></label>
                           <input id="t-phone-1" type="text" name="phone" class="form-control py-2" placeholder="Phone" value="" required>
                        </div>
                        <div id="error-t-phone-1" style="display: none;" class="invalid-feedback">
                        </div>
                     </div>
                  </div>
               </div>



               <div class="form-box mt-2">
                  <div class="form-title-wrap">
                     <h3 class="title">Payment Methods</h3>
                  </div>
                  <div class="form-content">
                     <div class="section-tab check-mark-tab text-center pb-4">
                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                           <div class="row g-1 w-100">


                              <script>
                                 window.onload = function() {
                                    document.getElementById("gateway_wallet_balance").checked = true;
                                 };
                              </script>
                              <script>
                                 window.onload = function() {
                                    document.getElementById("gateway_wallet_balance").checked = true;
                                 };
                              </script>
                              <script>
                                 window.onload = function() {
                                    document.getElementById("gateway_wallet_balance").checked = true;
                                 };
                              </script>
                              <label class="nav-item col-md-6 form-check-label nav-item gateway_wallet_balance" for="gateway_wallet_balance" role="presentation">
                                 <div class="col-md-12 mb-1 gateway_wallet_balance">
                                    <div id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="false" class=" nav-link ripple form-check nav-link p-2 px-3 m-1 d-flex border waves-effect" style="justify-content: space-between;border-radius: 4px !important;" tabindex="-1">
                                       <div class="d-flex mb-2 input justify-content-start gap-3 align-items-center">
                                          <input class="form-check-input mx-auto" type="radio" name="payment_gateway" id="gateway_wallet_balance" value="wallet_balance" required="">
                                          <span class="d-block pt-2 text-capitalize">
                                             Pay With <strong>wallet balance</strong></span>
                                       </div>
                                       <div class="d-block">
                                          <img src="{{ asset('assets/img/gateways/wallet_balance.png') }}" style="max-height:40px;background:transparent" alt="Wallet Balance">
                                       </div>
                                    </div>
                                 </div>
                              </label>
                           </div>
                        </ul>
                     </div>








                  </div>




               </div>

               <div class="form-box mt-2">
                  <div class="form-title-wrap">
                     <h3 class="title">Addon Services</h3>
                  </div>
                <div class="form-content">
  <div class="section-tab check-mark-tab text-center pb-4">
    <ul class="nav nav-pills justify-content-center" id="pills-tab" role="tablist">

      <li class="nav-item">
        <div class="addon-item">
          <div id="icon-baggage" class="icon-wrapper active">
            <img src="https://cdn-icons-png.flaticon.com/512/810/810185.png" alt="Baggage">
            <span class="badge-count">3</span>
          </div>
          <p class="addon-label">Baggage</p>
          <button class="btn-action change" onclick="openAddonModal('baggage')">CHANGE</button>
        </div>
      </li>

      <li class="nav-item">
        <div class="addon-item">
          <div id="icon-seat" class="icon-wrapper">
            <img src="https://cdn-icons-png.flaticon.com/512/3103/3103522.png" alt="Seat">
          </div>
          <p class="addon-label">Seat</p>
          <button class="btn-action add" onclick="openAddonModal('seat')"><i class="bi bi-plus-circle"></i> ADD</button>
        </div>
      </li>

      <li class="nav-item">
        <div class="addon-item">
          <div id="icon-meal" class="icon-wrapper">
            <img src="https://cdn-icons-png.flaticon.com/512/1046/1046748.png" alt="Meal">
          </div>
          <p class="addon-label">Meal</p>
          <button class="btn-action add" onclick="openAddonModal('meal')"><i class="bi bi-plus-circle"></i> ADD</button>
        </div>
      </li>

      <li class="nav-item">
        <div class="addon-item">
          <div id="icon-others" class="icon-wrapper">
            <img src="https://cdn-icons-png.flaticon.com/512/3003/3003035.png" alt="Others">
          </div>
          <p class="addon-label">Others</p>
          <button class="btn-action add" onclick="openAddonModal('others')"><i class="bi bi-plus-circle"></i> ADD</button>
        </div>
      </li>
    </ul>
  </div>
</div>

<div class="modal fade modal-right" id="addonModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Customize Your Trip</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-0">
        <ul class="nav nav-tabs nav-fill" id="addonTabs" role="tablist">
          <li class="nav-item">
            <button class="nav-link active" id="meal-tab" data-bs-toggle="tab" data-bs-target="#meal-panel" type="button">Meals</button>
          </li>
          <li class="nav-item">
            <button class="nav-link" id="bag-tab" data-bs-toggle="tab" data-bs-target="#bag-panel" type="button">Baggage</button>
          </li>
        </ul>

        <div class="tab-content p-3">
          <div class="tab-pane fade show active" id="meal-panel">
            <div id="meal-list-container"></div>
          </div>
          <div class="tab-pane fade" id="bag-panel">
            <div id="bag-list-container"></div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <div class="me-auto fw-bold text-primary">Total: <span id="modal-total-price">₹0</span></div>
        <button type="button" class="btn btn-primary" onclick="confirmSelection()">Confirm</button>
      </div>
    </div>
  </div>
</div>

                  <style>

                     /* Container alignment */
.modal.modal-right .modal-dialog {
  position: fixed;
  margin: auto;
  width: 600px; /* Set your preferred width */
  height: 100%;
  right: 0;
  top: 0;
  bottom: 0;
  -webkit-transform: translate3d(100%, 0, 0);
  transform: translate3d(100%, 0, 0);
}

/* Modal Content styling to fill height */
.modal.modal-right .modal-content {
  height: 100%;
  border-radius: 0; /* Optional: square edges look better for drawers */
  overflow-y: auto;
}

/* The 'Show' state */
.modal.modal-right.show .modal-dialog {
  -webkit-transform: translate3d(0, 0, 0);
  transform: translate3d(0, 0, 0);
}

/* Transition speed */
.modal.fade.modal-right .modal-dialog {
  transition: transform 0.3s ease-out;
}
                     /* Layout Containers */
                     .nav-pills {
                        gap: 30px;
                     }

                     .addon-item {
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        width: 100px;
                     }

                     /* Icon Styling */
                     .icon-wrapper {
                        width: 80px;
                        height: 80px;
                        background-color: #f0f0f0;
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        position: relative;
                        margin-bottom: 10px;
                        filter: grayscale(100%);
                        /* Default inactive state */
                        opacity: 0.6;
                     }

                     .icon-wrapper img {
                        width: 50px;
                        height: auto;
                     }

                     /* Active State (The Baggage look) */
                     .icon-wrapper.active {
                        filter: grayscale(0%);
                        opacity: 1;
                        background-color: #e3f2fd;
                        /* Light blue background */
                     }

                     /* Notification Badge */
                     .badge-count {
                        position: absolute;
                        top: 0;
                        right: 0;
                        background-color: #f39c12;
                        color: white;
                        border-radius: 50%;
                        width: 22px;
                        height: 22px;
                        font-size: 12px;
                        font-weight: bold;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                     }

                     /* Labels and Buttons */
                     .addon-label {
                        font-size: 14px;
                        color: #666;
                        margin-bottom: 5px;
                        font-weight: 500;
                     }

                     .btn-action {
                        background: none;
                        border: none;
                        font-weight: bold;
                        font-size: 13px;
                        cursor: pointer;
                        text-transform: uppercase;
                     }

                     .btn-action.add {
                        color: #0d6efd;
                        /* Bootstrap blue */
                     }

                     .btn-action.change {
                        color: #f39c12;
                        /* Orange */
                     }

                     .btn-action i {
                        margin-right: 3px;
                     }

                     /* Smooth transition when toggling color */
.icon-wrapper {
  transition: all 0.3s ease;
}

/* Modal styling to match your theme */
.modal-content {
    border-radius: 15px;
    border: none;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.modal-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid #eee;
    border-radius: 15px 15px 0 0;
}
                  </style>


               </div>














               <div class="col-lg-12">
                  <div class="input-box">
                     <div class="">
                        <div class="d-flex gap-3 alert border">
                           <input class="form-check-input" type="checkbox" id="agreechb" onchange="document.getElementById('booking').disabled = !this.checked;">
                           <label for="agreechb"> I agree to all<a target="_blank" href="" class=" waves-effect"> &nbsp; Terms &amp; Condition</a></label>
                        </div>
                     </div>
                  </div>
               </div>





               <div class="col-lg-12 mb-5">
                  <div class="btn-box mt-3">
                     <input type="hidden" name="response" value='@json($response)'>
                     <input type="hidden" name="TUI" value='@json($TUI)'>

                     <button style="height:50px" class="btn btn-primary w-100 btn-lg book waves-effect" type="submit" id="booking" disabled=""> Booking Confirm</button>
                  </div>
               </div>
            </form>
         </div>

         <div class="col-lg-4">
            <div class="sticky-top-sidebar mb-5">
               <div class="d-flex justify-content-between p-3 mb-2 border rounded-3 bg-white">
                  <div class="d-flex gap-2">
                     <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18.6316 8.40423L19.5895 7.45788C19.7877 7.25988 19.8991 6.99134 19.8991 6.71132C19.8991 6.43131 19.7877 6.16276 19.5895 5.96476C19.3913 5.76676 19.1225 5.65552 18.8422 5.65552C18.5618 5.65552 18.293 5.76676 18.0948 5.96476L17.1474 6.92162C15.6722 5.78164 13.8599 5.16313 11.9948 5.16313C10.1297 5.16313 8.31737 5.78164 6.84216 6.92162L5.88427 5.95424C5.68466 5.75624 5.41448 5.64556 5.13318 5.64655C4.85188 5.64753 4.58248 5.7601 4.38427 5.9595C4.18606 6.1589 4.07525 6.42878 4.07624 6.70978C4.07723 6.99078 4.18992 7.25988 4.38953 7.45788L5.35795 8.41475C4.20323 9.88426 3.57668 11.6989 3.57901 13.5671C3.57557 14.9082 3.89318 16.2307 4.50535 17.4243C5.11752 18.6178 6.0065 19.6479 7.09816 20.4286C8.18981 21.2092 9.4525 21.7178 10.7809 21.912C12.1093 22.1061 13.465 21.9802 14.7347 21.5447C16.0045 21.1092 17.1517 20.3767 18.0805 19.4083C19.0093 18.44 19.6929 17.2638 20.0743 15.9779C20.4556 14.6921 20.5236 13.3337 20.2727 12.0163C20.0217 10.6988 19.4591 9.46036 18.6316 8.40423ZM12.0001 19.8761C10.7509 19.8761 9.52982 19.5061 8.49119 18.8128C7.45257 18.1196 6.64306 17.1342 6.16503 15.9814C5.687 14.8286 5.56193 13.5601 5.80563 12.3363C6.04932 11.1124 6.65084 9.98829 7.53412 9.10596C8.4174 8.22363 9.54277 7.62276 10.7679 7.37933C11.9931 7.13589 13.2629 7.26083 14.417 7.73834C15.5711 8.21586 16.5575 9.02449 17.2514 10.062C17.9454 11.0995 18.3159 12.3193 18.3159 13.5671C18.3159 15.2403 17.6504 16.8451 16.466 18.0282C15.2816 19.2114 13.6751 19.8761 12.0001 19.8761ZM9.8948 4.10361H14.1053C14.3845 4.10361 14.6522 3.99282 14.8496 3.79563C15.0471 3.59844 15.158 3.33098 15.158 3.05211C15.158 2.77323 15.0471 2.50578 14.8496 2.30859C14.6522 2.11139 14.3845 2.00061 14.1053 2.00061H9.8948C9.61562 2.00061 9.34788 2.11139 9.15047 2.30859C8.95307 2.50578 8.84216 2.77323 8.84216 3.05211C8.84216 3.33098 8.95307 3.59844 9.15047 3.79563C9.34788 3.99282 9.61562 4.10361 9.8948 4.10361ZM13.0527 10.4126C13.0527 10.1337 12.9418 9.86627 12.7444 9.66907C12.547 9.47188 12.2792 9.3611 12.0001 9.3611C11.7209 9.3611 11.4531 9.47188 11.2557 9.66907C11.0583 9.86627 10.9474 10.1337 10.9474 10.4126V12.3999C10.7091 12.6129 10.5411 12.8931 10.4657 13.2035C10.3902 13.5139 10.4109 13.8399 10.5251 14.1383C10.6392 14.4367 10.8413 14.6935 11.1047 14.8746C11.368 15.0558 11.6803 15.1528 12.0001 15.1528C12.3198 15.1528 12.6321 15.0558 12.8955 14.8746C13.1588 14.6935 13.361 14.4367 13.4751 14.1383C13.5892 13.8399 13.6099 13.5139 13.5345 13.2035C13.459 12.8931 13.291 12.6129 13.0527 12.3999V10.4126Z" fill="#1882FF">
                        </path>
                     </svg>
                     <p class="m-0">Time Remaining</p>
                  </div>
                  <h4 class="m-0"><strong id="timer">09:43</strong></h4>
               </div>

               <script>
                  $(function() {
                     let seconds = 600; // 10 minutes in seconds
                     const timerElement = document.getElementById('timer');

                     function updateTimer() {
                        const m = Math.floor(seconds / 60);
                        const s = seconds % 60;
                        timerElement.textContent = (m < 10 ? '0' + m : m) + ':' + (s < 10 ? '0' + s : s);

                        if (--seconds < 0) {
                           clearInterval(interval);
                           window.location.href = '{{ url(' / ') }}'; // Replace with your URL
                        }
                     }
                     // Update immediately and then every second
                     updateTimer();
                     const interval = setInterval(updateTimer, 1000);
                  });



                  // Data for the popup content
const addonData = {
    baggage: { title: "Manage Baggage", body: "Select weight: <select class='form-control'><option>20kg</option><option>25kg</option><option>30kg</option></select>" },
    seat: { title: "Select Your Seat", body: "Choose a seat from the map... <div class='alert alert-info mt-2'>Window seats available</div>" },
    meal: { title: "Choose Your Meal", body: "<input type='radio' name='m'> Veg <br> <input type='radio' name='m'> Non-Veg" },
    others: { title: "Special Requests", body: "Additional insurance or priority boarding options." }
};

let currentType = '';

function openAddonModal(jsonData) {
   const ssrList = jsonData.Trips[0].Journey[0].Segments[0].SSR;
    
    const mealContainer = document.getElementById('meal-list-container');
    const bagContainer = document.getElementById('bag-list-container');

    // Helper to generate the list items
    const createItemHTML = (item) => `
        <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
            <div style="flex: 1;">
                <div class="fw-bold small">${item.Description}</div>
                <div class="text-success fw-bold">₹${item.Charge}</div>
            </div>
            <div class="input-group" style="width: 110px;">
                <button class="btn btn-outline-secondary btn-sm" onclick="updateQty('${item.Code}', -1, ${item.Charge})">-</button>
                <input type="text" class="form-control form-control-sm text-center bg-white" 
                       id="qty-${item.Code}" value="${selections[item.Code]?.qty || 0}" readonly>
                <button class="btn btn-outline-secondary btn-sm" onclick="updateQty('${item.Code}', 1, ${item.Charge})">+</button>
            </div>
        </div>
    `;

    // Filter and Render
    mealContainer.innerHTML = ssrList.filter(i => i.Type === "1").map(createItemHTML).join('');
    bagContainer.innerHTML = ssrList.filter(i => i.Type === "2").map(createItemHTML).join('');

    new bootstrap.Modal(document.getElementById('addonModal')).show();
}
function updateQty(code, change, price) {
    if (!selections[code]) selections[code] = { qty: 0, price: price };
    
    let newQty = selections[code].qty + change;
    if (newQty < 0) newQty = 0;
    if (newQty > 10) newQty = 10; // Optional limit

    selections[code].qty = newQty;
    document.getElementById(`qty-${code}`).value = newQty;
    
    calculateModalTotal();
}

function calculateModalTotal() {
    const total = Object.values(selections).reduce((sum, item) => sum + (item.qty * item.price), 0);
    document.getElementById('modal-total-price').innerText = `₹${total}`;
}
function confirmSelection() {
   console.log("Final Selections:", selections);
    // Add your logic to update the main UI here
    bootstrap.Modal.getInstance(document.getElementById('addonModal')).hide();
}
               </script>
               <!-- ONEWAY FLIGHT -->









               <div class="form-box booking-detail-form mb-2">
                  <div class="form-title-wrap p-3">
                     <h6 class="text-capitalize m-0">{{ $query['trip_type'] === 'oneway' ? 'Oneway' : 'Round' }} Flight Details</h6>
                  </div>
                  <div class="form-content">
                     <div class="card-item shadow-none radius-none mb-0">

                        <?php



                        $allPrices = 0;
                        foreach ($response as $key => $rows) {




                           $segment = json_decode($rows);


                           $decoded = $segment->NetFare ? json_decode($segment->NetFare, true) : null;

                           if ($decoded) {
                              $allPrices +=  $decoded;
                           }


                        ?>
                           <div class="row g-2">
                              <div class="col-md-3">
                                 <img class="w-100" src="https://assets.duffel.com/img/airlines/for-light-background/full-color-logo/{{ $segment->Provider }}.svg" style="background: #fff; border-radius: 5px; padding: 7px; margin-bottom: 13px;height: 75px;">
                              </div>
                              <div class="col-md-9">

                                 <li class="fs-6 d-flex align-items-center gap-1 ">
                                    <span class="text-white w-100" style="line-height: 16px">
                                       <strong class="d-flex align-items-center gap-2 justify-content-between">
                                          <div>

                                             {{ $segment->From }}
                                             <small class="d-block time">
                                                {{ \Carbon\Carbon::parse($segment->DepartureTime)->format('h:i A') }}


                                             </small>
                                          </div>
                                          <svg style="min-width:50px;margin-top:18px;" xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                             <path d="M5 12h13M12 5l7 7-7 7"></path>
                                          </svg>
                                          <div class="text-end">
                                             {{ $segment->To }}
                                             <small class="d-block time">
                                                {{ \Carbon\Carbon::parse($segment->ArrivalTime)->format('h:i A') }}

                                             </small>
                                          </div>
                                       </strong>
                                    </span>
                                 </li>
                                 <ul class="list-items list-items-2 py-3 pb-0 pt-0">
                                    <li class="d-flex mt-1 gap-1">
                                       <ul class="mx-0 w-100 mb-2">
                                          <li class="lh-1 mt-0 d-flex justify-content-between">
                                             <div class="color-light">Flight</div>
                                             <div class="">{{ $segment->Provider }}</div>
                                          </li>

                                          <li class="lh-1 mt-2 d-flex justify-content-between">
                                             <div class="color-light">Airline</div>
                                             <div class="">{{ $segment->FlightNo }}</div>
                                          </li>
                                       </ul>
                                    </li>
                                 </ul>
                              </div>
                           </div>


                        <?php
                        }




                        ?>


                        <ul class="list-items list-items-2 py-3 pb-0 pt-0">
                           <li class="section-block my-3 mb-3 mt-2"></li>
                        </ul>
                        <ul class="list-items list-items-2 py-3 pb-0 pt-0 ">
                           <li class="lh-1 mt-0 gap-5"><span>Baggage</span>

                              1 PC
                           </li>
                           <li class="lh-1 mt-3 gap-5"><span>Cabin Baggage</span>0 KG</li>
                        </ul>
                     </div>
                  </div>
               </div>
               <div class="form-box booking-detail-form mb-4">
                  <div class="form-title-wrap p-3">
                     <h6 class="text-capitalize m-0">Price Details</h6>
                  </div>
                  <div class="form-box booking-detail-form mb-0">
                     <div class="form-content">
                        <div class="card-item shadow-none radius-none mb-0">


                           <ul class="list-items list-items-2 py-0">
                              <li class="lh-1 mb-2 d-flex gap-0">
                                 <span>Base Fares </span> ₹
                                 <div id="adult-price">


                                    <?php

                                    echo $allPrices;
                                    ?>
                                 </div>
                              </li>
                              <li class="lh-1 mb-2 d-flex gap-0">
                                 <span>GrossFare </span> ₹
                                 <div id="adult-price">

                                    <?php

                                    echo $allPrices;
                                    ?>
                                 </div>
                              </li>

                           </ul>
                        </div>
                     </div>
                     <div class="form-title-wrap p-3">
                        <ul class="row">
                           <li class="col-6 d-flex align-items-center">
                              <strong class="text-uppercase">Booking Price</strong>
                           </li>
                           <strong class="col-6 d-flex align-items-center h4 m-0 gap-0">
                              <small class="mx-2">₹ </small>
                              <?php

                              echo $allPrices;
                              ?>
                           </strong>

                        </ul>
                     </div>
                  </div>

               </div>







            </div>
         </div>
      </div>
   </div>
</section>









<!-- =================== MOBILE APP =================== -->
<section class="app-download-section py-5">
   <div class="container">
      <div class="app-download-box">
         <!-- LEFT: MOBILE IMAGE -->
         <div class="app-left">
            <img src="{{ asset('frontend/img/mobo-app.png') }}" alt="Mobile App" class="img-fluid">
         </div>
         <!-- CENTER: TEXT + BUTTONS -->
         <div class="app-center">
            <h2>Download<br>Our Mobile App</h2>
            <div class="store-buttons">
               <img src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg"
                  alt="App Store">
               <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg"
                  alt="Google Play">
            </div>
         </div>

         <!-- DIVIDER -->
         <div class="app-divider"></div>

         <!-- RIGHT: QR -->
         <div class="app-right">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=https://akbartravelsonline.com"
               alt="QR Code">
            <p>Scan the QR Code to download<br>the Akbartravels Mobile App</p>
         </div>

      </div>
   </div>
</section>

@endsection

<style>
   /* Modal */
   .modal-content {
      background: #dad9d9;
      color: #fff;
      border-radius: 18px;
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 25px 60px rgba(0, 0, 0, 0.6);
      animation: fadeSlide 0.4s ease;
   }

   @keyframes fadeSlide {
      from {
         opacity: 0;
         transform: translateY(30px);
      }

      to {
         opacity: 1;
         transform: translateY(0);
      }
   }

   .section-title {
      font-weight: 600;
      font-size: 14px;
      letter-spacing: 1px;
      margin-bottom: 15px;
      color: gold;
      text-transform: uppercase;
   }

   /* Seats */
   .airplane {
      background: #c5c4c4;
      padding: 20px;
      border-radius: 15px;
   }

   .seat {
      width: 45px;
      height: 45px;
      border-radius: 8px;
      margin: 6px;
      border: 1px solid #555;
      background: #2b2b2b;
      color: #fff;
      font-size: 13px;
      transition: 0.3s;
      cursor: pointer;
   }

   .seat:hover {
      transform: scale(1.1);
      background: #444;
   }

   .seat.selected {
      background: gold;
      color: #000;
      border-color: gold;
      box-shadow: 0 0 15px gold;
   }

   .seat.booked {
      background: #444;
      color: #888;
      cursor: not-allowed;
      text-decoration: line-through;
   }

   .aisle {
      width: 40px;
   }

   /* Seat Legend */
   .legend {
      display: flex;
      justify-content: center;
      gap: 25px;
      margin-top: 15px;
      font-size: 14px;
   }

   .legend-box {
      width: 18px;
      height: 18px;
      border-radius: 4px;
      display: inline-block;
      margin-right: 6px;
   }

   .available-box {
      background: #2b2b2b;
      border: 1px solid #555;
   }

   .selected-box {
      background: gold;
   }

   .booked-box {
      background: #444;
   }

   /* Baggage */
   .baggage-option {
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 12px;
      padding: 14px 18px;
      margin-bottom: 12px;
      cursor: pointer;
      transition: 0.3s;
      background: #e9e9e9;
      display: flex;
      justify-content: space-between;
      align-items: center;
   }

   .baggage-option:hover {
      background: #dfdfdf;
   }

   .baggage-option input {
      margin-right: 10px;
   }

   /* Total */
   .total-box {
      background: #e9e9e9;
      padding: 15px;
      border-radius: 12px;
      margin-top: 20px;
      font-size: 16px;
   }

   .price-highlight {
      font-weight: 600;
      font-size: 20px;
   }

   .price-zero {
      color: #fff;
   }

   .price-positive {
      color: gold;
   }

   .btn-save {
      background: gold;
      border: none;
      font-weight: 600;
      color: #000;
   }
</style>