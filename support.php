
<?php
$title = 'Support RACO';
require 'includes/header.php';

$waNumber = preg_replace('/\D+/', '', $S['wa'] ?? '2348026994164');

$donationMessage = rawurlencode(
    'Hello RACO, I would like to make a donation/support your work. Please guide me.'
);

$receiptMessage = rawurlencode(
    'Hello RACO, I have made a donation and would like to notify you. Please let me know how to submit my payment confirmation.'
);

$generalMessage = rawurlencode(
    'Hello RACO, I am interested in volunteering or partnering with your organisation.'
);
?>

<style>
/* =========================================
   RACO SUPPORT & DONATION PAGE
========================================= */

.support-page {
    --sp-coral: #EF806B;
    --sp-navy: #17202B;
    --sp-muted: #69717B;
    --sp-light: #F4F3F1;
    --sp-border: #E8E5E1;
    color: var(--sp-navy);
}

.support-page * {
    box-sizing: border-box;
}

.support-page .sp-wrap {
    width: min(1160px, 92%);
    margin: 0 auto;
}

.support-page .sp-section {
    padding: 76px 0;
}

.support-page .sp-alt {
    background: var(--sp-light);
}

.support-page .sp-label {
    display: inline-block;
    color: var(--sp-coral);
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1.7px;
    text-transform: uppercase;
    margin-bottom: 14px;
}

.support-page h1,
.support-page h2,
.support-page h3,
.support-page p {
    margin-top: 0;
}

.support-page h1 {
    font-size: clamp(38px, 6vw, 65px);
    line-height: 1.08;
    max-width: 760px;
    margin-bottom: 22px;
    letter-spacing: -1.8px;
}

.support-page h2 {
    font-size: clamp(29px, 4vw, 42px);
    line-height: 1.15;
    letter-spacing: -1px;
    margin-bottom: 15px;
}

.support-page h3 {
    font-size: 19px;
    margin-bottom: 10px;
}

.support-page p {
    color: var(--sp-muted);
    line-height: 1.8;
}

.support-page .sp-intro {
    max-width: 690px;
    font-size: 17px;
}

.support-page .sp-heading {
    max-width: 700px;
    margin-bottom: 36px;
}

.support-page .sp-hero {
    position: relative;
    overflow: hidden;
    padding: 100px 0 90px;
    background:
        radial-gradient(circle at 85% 20%, rgba(239,128,107,.16), transparent 32%),
        linear-gradient(135deg, #F8F5F1 0%, #FFFFFF 60%, #F8EAE5 100%);
}

.support-page .sp-hero-content {
    max-width: 790px;
}

.support-page .sp-hero h1 span {
    color: var(--sp-coral);
}

.support-page .sp-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 13px;
    margin-top: 28px;
}

.support-page .sp-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 48px;
    padding: 13px 22px;
    border-radius: 7px;
    text-decoration: none;
    font-weight: 750;
    font-size: 14px;
    transition: .2s ease;
    border: 1px solid transparent;
    cursor: pointer;
}

.support-page .sp-btn:hover {
    transform: translateY(-2px);
}

.support-page .sp-btn-primary {
    background: var(--sp-coral);
    color: #fff;
}

.support-page .sp-btn-primary:hover {
    background: #dc6c57;
    color: #fff;
}

.support-page .sp-btn-outline {
    color: var(--sp-navy);
    border-color: var(--sp-border);
    background: #fff;
}

.support-page .sp-btn-outline:hover {
    border-color: var(--sp-coral);
}

.support-page .sp-grid {
    display: grid;
    gap: 22px;
}

.support-page .sp-grid-3 {
    grid-template-columns: repeat(3, minmax(0, 1fr));
}

.support-page .sp-grid-2 {
    grid-template-columns: repeat(2, minmax(0, 1fr));
}

.support-page .sp-card {
    height: 100%;
    padding: 27px;
    background: #fff;
    border: 1px solid var(--sp-border);
    border-radius: 13px;
    box-shadow: 0 8px 28px rgba(23,32,43,.035);
}

.support-page .sp-card p:last-child {
    margin-bottom: 0;
}

.support-page .sp-card-icon {
    width: 45px;
    height: 45px;
    display: grid;
    place-items: center;
    border-radius: 11px;
    background: #FFF0EC;
    color: var(--sp-coral);
    font-size: 21px;
    margin-bottom: 20px;
}

.support-page .sp-amount {
    color: var(--sp-navy);
    font-size: 25px;
    font-weight: 850;
    letter-spacing: -.5px;
    margin: 13px 0 5px;
}

.support-page .sp-amount-label {
    color: var(--sp-muted);
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .8px;
}

.support-page .sp-featured {
    border: 2px solid var(--sp-coral);
    position: relative;
}

.support-page .sp-featured-tag {
    display: inline-block;
    background: #FFF0EC;
    color: #B94E3D;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .6px;
    margin-bottom: 14px;
}

.support-page .sp-price-list {
    display: grid;
    gap: 13px;
    margin-top: 22px;
}

.support-page .sp-price-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 13px 0;
    border-top: 1px solid var(--sp-border);
}

.support-page .sp-price-row span {
    color: var(--sp-muted);
    font-size: 14px;
}

.support-page .sp-price-row strong {
    color: var(--sp-navy);
    white-space: nowrap;
}

.support-page .sp-note {
    background: #FFF8F4;
    border: 1px solid #F4D7CE;
    border-radius: 10px;
    padding: 17px 20px;
    color: #69483F;
    line-height: 1.7;
    font-size: 13px;
    margin-top: 24px;
}

.support-page .sp-bank-card {
    background: #fff;
    border: 1px solid var(--sp-border);
    border-radius: 13px;
    padding: 24px;
}

.support-page .sp-bank-name {
    font-size: 19px;
    font-weight: 850;
    margin-bottom: 5px;
}

.support-page .sp-bank-type {
    color: var(--sp-muted);
    font-size: 12px;
    margin-bottom: 22px;
}

.support-page .sp-account-label {
    display: block;
    color: var(--sp-muted);
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: .8px;
    font-weight: 750;
    margin-bottom: 5px;
}

.support-page .sp-account-name {
    font-size: 13px;
    line-height: 1.6;
    font-weight: 750;
    margin-bottom: 17px;
    overflow-wrap: anywhere;
}

.support-page .sp-account-number {
    font-size: 25px;
    font-weight: 850;
    letter-spacing: 1px;
    margin-bottom: 16px;
    font-variant-numeric: tabular-nums;
}

.support-page .sp-copy {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: 1px solid var(--sp-border);
    border-radius: 6px;
    background: #fff;
    padding: 10px 14px;
    color: var(--sp-navy);
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s ease;
}

.support-page .sp-copy:hover {
    border-color: var(--sp-coral);
    color: #B94E3D;
}

.support-page .sp-copy-status {
    min-height: 18px;
    display: block;
    font-size: 11px;
    color: #28764A;
    margin-top: 8px;
}

.support-page .sp-currency {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 43px;
    height: 43px;
    border-radius: 50%;
    background: #FFF0EC;
    color: #B94E3D;
    font-size: 17px;
    font-weight: 850;
    margin-bottom: 15px;
}

.support-page .sp-international {
    margin-top: 30px;
    padding: 30px;
    border-radius: 13px;
    background: #fff;
    border: 1px solid var(--sp-border);
}

.support-page .sp-international h3 {
    margin-bottom: 7px;
}

.support-page .sp-bank-info {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
    margin-top: 24px;
}

.support-page .sp-bank-info div {
    background: var(--sp-light);
    border-radius: 8px;
    padding: 15px;
    overflow-wrap: anywhere;
}

.support-page .sp-bank-info span {
    display: block;
    color: var(--sp-muted);
    font-size: 11px;
    text-transform: uppercase;
    font-weight: 750;
    margin-bottom: 6px;
}

.support-page .sp-bank-info strong {
    font-size: 14px;
}

.support-page .sp-steps {
    counter-reset: sp-step;
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
}

.support-page .sp-step {
    padding: 24px;
    border-radius: 12px;
    background: #fff;
    border: 1px solid var(--sp-border);
}

.support-page .sp-step::before {
    counter-increment: sp-step;
    content: counter(sp-step, decimal-leading-zero);
    display: block;
    color: var(--sp-coral);
    font-size: 25px;
    font-weight: 900;
    margin-bottom: 18px;
}

.support-page .sp-final {
    background: var(--sp-navy);
    color: #fff;
    padding: 65px 0;
}

.support-page .sp-final h2 {
    color: #fff;
}

.support-page .sp-final p {
    color: rgba(255,255,255,.75);
    max-width: 680px;
}

.support-page .sp-final .sp-btn-outline {
    background: transparent;
    border-color: rgba(255,255,255,.4);
    color: #fff;
}

.support-page .sp-final .sp-btn-outline:hover {
    border-color: var(--sp-coral);
}

@media(max-width: 850px) {
    .support-page .sp-grid-3 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .support-page .sp-steps {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 600px) {
    .support-page .sp-section {
        padding: 55px 0;
    }

    .support-page .sp-hero {
        padding: 70px 0;
    }

    .support-page .sp-grid-3,
    .support-page .sp-grid-2,
    .support-page .sp-bank-info {
        grid-template-columns: 1fr;
    }

    .support-page .sp-card,
    .support-page .sp-bank-card {
        padding: 21px;
    }

    .support-page .sp-actions {
        flex-direction: column;
    }

    .support-page .sp-actions .sp-btn {
        width: 100%;
    }

    .support-page .sp-account-number {
        font-size: 23px;
    }
}
</style>

<div class="support-page">

    <!-- HERO -->
    <section class="sp-hero">
        <div class="sp-wrap">
            <div class="sp-hero-content">
                <span class="sp-label">Support RACO Commission</span>

                <h1>
                    Your generosity can
                    <span>change a life.</span>
                </h1>

                <p class="sp-intro">
                    Every child deserves an opportunity to learn, grow and live
                    with dignity. Your support helps RACO provide care,
                    education, meals, shelter and opportunities for vulnerable
                    children, young people and rural families.
                </p>

                <div class="sp-actions">
                    <a href="#donation-accounts" class="sp-btn sp-btn-primary">
                        Make a Donation
                    </a>

                    <a href="#sponsorship" class="sp-btn sp-btn-outline">
                        Explore Sponsorship
                    </a>
                </div>
            </div>
        </div>
    </section>


    <!-- WHY SUPPORT RACO -->
    <section class="sp-section">
        <div class="sp-wrap">

            <div class="sp-heading">
                <span class="sp-label">Why your support matters</span>
                <h2>Be part of something meaningful.</h2>
                <p>
                    Your contribution helps strengthen the work RACO carries
                    out through child care, education, community development
                    and support for vulnerable families.
                </p>
            </div>

            <div class="sp-grid sp-grid-3">

                <div class="sp-card">
                    <div class="sp-card-icon">♡</div>
                    <h3>Child Welfare and Care</h3>
                    <p>
                        Help provide nutritious meals, safe shelter, clothing,
                        essential supplies and daily care for children in need.
                    </p>
                </div>

                <div class="sp-card">
                    <div class="sp-card-icon">✎</div>
                    <h3>Education</h3>
                    <p>
                        Support school materials, uniforms, learning resources
                        and opportunities for children and university students.
                    </p>
                </div>

                <div class="sp-card">
                    <div class="sp-card-icon">+</div>
                    <h3>Health and Wellbeing</h3>
                    <p>
                        Contribute towards medical outreaches, healthcare
                        support and the wellbeing of vulnerable communities.
                    </p>
                </div>

                <div class="sp-card">
                    <div class="sp-card-icon">♧</div>
                    <h3>Widows' Empowerment</h3>
                    <p>
                        Help rural widows access empowerment opportunities,
                        practical skills and livelihood support.
                    </p>
                </div>

                <div class="sp-card">
                    <div class="sp-card-icon">⚒</div>
                    <h3>Youth Development</h3>
                    <p>
                        Support vocational training, skills acquisition and
                        opportunities that help young people build a future.
                    </p>
                </div>

                <div class="sp-card">
                    <div class="sp-card-icon">◎</div>
                    <h3>Community Outreach</h3>
                    <p>
                        Help extend care and practical assistance to
                        underserved rural communities and families.
                    </p>
                </div>

            </div>
        </div>
    </section>


    <!-- SPONSORSHIP OPPORTUNITIES -->
    <section class="sp-section sp-alt" id="sponsorship">
        <div class="sp-wrap">

            <div class="sp-heading">
                <span class="sp-label">Direct sponsorship</span>
                <h2>Choose a cause to support.</h2>
                <p>
                    You can contribute towards a specific programme or make a
                    general donation to support RACO's work.
                </p>
            </div>

            <div class="sp-grid sp-grid-3">

                <!-- FEED A CHILD -->
                <div class="sp-card sp-featured">
                    <span class="sp-featured-tag">Most Needed</span>

                    <h3>Feed a Child Initiative</h3>

                    <p>
                        Help provide nutritious hot meals for children
                        attending RACO Primary School.
                    </p>

                    <div class="sp-price-list">

                        <div class="sp-price-row">
                            <span>One day</span>
                            <strong>₦1,500</strong>
                        </div>

                        <div class="sp-price-row">
                            <span>One week (7 days)</span>
                            <strong>₦10,500</strong>
                        </div>

                        <div class="sp-price-row">
                            <span>One month (30 days)</span>
                            <strong>₦45,000</strong>
                        </div>

                    </div>

                    <p class="sp-note">
                        These figures are calculated from the published
                        daily meal cost of ₦1,500. Weekly and monthly
                        amounts represent seven and thirty days respectively.
                    </p>
                </div>


                <!-- BACK TO SCHOOL -->
                <div class="sp-card">
                    <div class="sp-card-icon">✎</div>

                    <h3>Back 2 School Kit</h3>

                    <p>
                        Help a child prepare for school with essential
                        educational materials and school supplies.
                    </p>

                    <div class="sp-price-list">

                        <div class="sp-price-row">
                            <span>Uniforms and shoes</span>
                            <strong>₦25,000</strong>
                        </div>

                        <div class="sp-price-row">
                            <span>Full annual educational kit</span>
                            <strong>₦50,000</strong>
                        </div>

                    </div>

                    <p class="sp-note">
                        The full kit includes textbooks, notebooks, a school
                        bag, school shoes and two customised uniforms.
                    </p>
                </div>


                <!-- HIGHER EDUCATION -->
                <div class="sp-card">
                    <div class="sp-card-icon">⌂</div>

                    <h3>Higher Education Fund</h3>

                    <p>
                        Help RACO's university students and JAMB scholars
                        pursue their educational ambitions.
                    </p>

                    <div class="sp-amount">₦350,000+</div>
                    <span class="sp-amount-label">
                        Annual university sponsorship
                    </span>

                    <p style="margin-top:20px">
                        Contributions support educational needs such as
                        tuition, accommodation and student stipends.
                    </p>

                </div>

            </div>

            <p class="sp-note">
                You are not restricted to the sponsorship amounts displayed.
                Any contribution, large or small, is welcome. Please contact
                RACO if you would like to support a particular child or
                programme.
            </p>

        </div>
    </section>


    <!-- NAIRA BANK ACCOUNTS -->
    <section class="sp-section" id="donation-accounts">
        <div class="sp-wrap">

            <div class="sp-heading">
                <span class="sp-label">Make a contribution</span>
                <h2>Official Naira Donation Accounts</h2>
                <p>
                    You can support RACO through any of the official bank
                    accounts listed below. All accounts are registered under
                    the same organisation name.
                </p>
            </div>

            <div class="sp-grid sp-grid-3">

                <div class="sp-bank-card">
                    <div class="sp-bank-name">GTBank</div>
                    <div class="sp-bank-type">Primary Naira Donation Account</div>

                    <span class="sp-account-label">Account name</span>
                    <div class="sp-account-name">
                        RACO CHILD AND RURAL CARE INITIATIVE
                    </div>

                    <span class="sp-account-label">Account number</span>
                    <div class="sp-account-number">0013429462</div>

                    <button type="button" class="sp-copy"
                        data-copy="0013429462">
                        Copy Account Number
                    </button>
                    <span class="sp-copy-status" aria-live="polite"></span>
                </div>


                <div class="sp-bank-card">
                    <div class="sp-bank-name">FCMB</div>
                    <div class="sp-bank-type">Naira Donation Account</div>

                    <span class="sp-account-label">Account name</span>
                    <div class="sp-account-name">
                        RACO CHILD AND RURAL CARE INITIATIVE
                    </div>

                    <span class="sp-account-label">Account number</span>
                    <div class="sp-account-number">4668537042</div>

                    <button type="button" class="sp-copy"
                        data-copy="4668537042">
                        Copy Account Number
                    </button>
                    <span class="sp-copy-status" aria-live="polite"></span>
                </div>


                <div class="sp-bank-card">
                    <div class="sp-bank-name">Polaris Bank</div>
                    <div class="sp-bank-type">Naira Donation Account</div>

                    <span class="sp-account-label">Account name</span>
                    <div class="sp-account-name">
                        RACO CHILD AND RURAL CARE INITIATIVE
                    </div>

                    <span class="sp-account-label">Account number</span>
                    <div class="sp-account-number">1770634650</div>

                    <button type="button" class="sp-copy"
                        data-copy="1770634650">
                        Copy Account Number
                    </button>
                    <span class="sp-copy-status" aria-live="polite"></span>
                </div>

            </div>

            <p class="sp-note">
                Before confirming a transfer, please check that the
                beneficiary account name displayed by your bank is
                RACO CHILD AND RURAL CARE INITIATIVE.
            </p>

        </div>
    </section>


    <!-- INTERNATIONAL DONATIONS -->
    <section class="sp-section sp-alt">
        <div class="sp-wrap">

            <div class="sp-heading">
                <span class="sp-label">Giving from anywhere</span>
                <h2>International Donations</h2>
                <p>
                    Friends, partners and supporters outside Nigeria can
                    contribute through RACO's GTBank domiciliary accounts.
                </p>
            </div>

            <div class="sp-grid sp-grid-3">

                <div class="sp-bank-card">
                    <div class="sp-currency">$</div>
                    <h3>US Dollar Account</h3>

                    <span class="sp-account-label">GTBank USD Domiciliary</span>
                    <div class="sp-account-number">0013429486</div>

                    <button type="button" class="sp-copy"
                        data-copy="0013429486">
                        Copy Account Number
                    </button>
                    <span class="sp-copy-status" aria-live="polite"></span>
                </div>


                <div class="sp-bank-card">
                    <div class="sp-currency">€</div>
                    <h3>Euro Account</h3>

                    <span class="sp-account-label">GTBank EUR Domiciliary</span>
                    <div class="sp-account-number">0013429503</div>

                    <button type="button" class="sp-copy"
                        data-copy="0013429503">
                        Copy Account Number
                    </button>
                    <span class="sp-copy-status" aria-live="polite"></span>
                </div>


                <div class="sp-bank-card">
                    <div class="sp-currency">£</div>
                    <h3>British Pound Account</h3>

                    <span class="sp-account-label">GTBank GBP Domiciliary</span>
                    <div class="sp-account-number">0013429493</div>

                    <button type="button" class="sp-copy"
                        data-copy="0013429493">
                        Copy Account Number
                    </button>
                    <span class="sp-copy-status" aria-live="polite"></span>
                </div>

            </div>


            <div class="sp-international">

                <h3>International Bank Transfer Information</h3>

                <p>
                    Use the following organisation and bank information
                    when arranging an international transfer.
                </p>

                <div class="sp-bank-info">

                    <div>
                        <span>Account name</span>
                        <strong>RACO CHILD AND RURAL CARE INITIATIVE</strong>
                    </div>

                    <div>
                        <span>Bank</span>
                        <strong>Guaranty Trust Bank (GTBank), Nigeria</strong>
                    </div>

                    <div>
                        <span>SWIFT code</span>
                        <strong>GTBINGNLAIFP</strong>
                    </div>

                    <div>
                        <span>Bank code (as published)</span>
                        <strong>058-152272</strong>
                    </div>

                </div>

                <p class="sp-note">
                    International transfer fees, intermediary bank charges
                    and currency conversion rates may vary. Please confirm
                    the transfer requirements with your bank before sending.
                </p>

            </div>

        </div>
    </section>


    <!-- OTHER WAYS TO HELP -->
    <section class="sp-section">
        <div class="sp-wrap">

            <div class="sp-heading">
                <span class="sp-label">Beyond financial donations</span>
                <h2>There are many ways to make a difference.</h2>
                <p>
                    Your time, professional skills, resources and
                    partnerships can also help strengthen our work.
                </p>
            </div>

            <div class="sp-grid sp-grid-2">

                <div class="sp-card">
                    <div class="sp-card-icon">♡</div>
                    <h3>Volunteer</h3>
                    <p>
                        Teach, mentor, provide professional services,
                        support medical outreaches or assist with
                        RACO programmes and events.
                    </p>
                </div>

                <div class="sp-card">
                    <div class="sp-card-icon">▣</div>
                    <h3>Donate Materials</h3>
                    <p>
                        Contribute food, clothing, books, school supplies,
                        learning materials and other useful resources.
                    </p>
                </div>

                <div class="sp-card">
                    <div class="sp-card-icon">◎</div>
                    <h3>Corporate Partnership</h3>
                    <p>
                        Companies, churches, foundations and institutions
                        can partner with RACO on education, healthcare,
                        child welfare and community development.
                    </p>
                </div>

                <div class="sp-card">
                    <div class="sp-card-icon">↗</div>
                    <h3>Spread the Word</h3>
                    <p>
                        Share RACO's mission with friends, family,
                        organisations and potential supporters.
                        Your recommendation can open new doors.
                    </p>
                </div>

            </div>

        </div>
    </section>


    <!-- DONATION CONFIRMATION -->
    <section class="sp-section sp-alt">
        <div class="sp-wrap">

            <div class="sp-heading">
                <span class="sp-label">After making a donation</span>
                <h2>Let us know about your support.</h2>
                <p>
                    After completing a transfer, kindly contact RACO
                    through WhatsApp so the team can acknowledge your
                    contribution and provide any necessary guidance.
                </p>
            </div>

            <div class="sp-steps">

                <div class="sp-step">
                    <h3>Make your transfer</h3>
                    <p>
                        Choose one of the official accounts above
                        and complete your donation.
                    </p>
                </div>

                <div class="sp-step">
                    <h3>Notify RACO</h3>
                    <p>
                        Send a WhatsApp message to let the team know
                        that you have made a contribution.
                    </p>
                </div>

                <div class="sp-step">
                    <h3>Share confirmation</h3>
                    <p>
                        Provide your payment confirmation privately
                        so the team can identify and acknowledge
                        the donation.
                    </p>
                </div>

            </div>

            <div class="sp-actions">
                <a class="sp-btn sp-btn-primary"
                   href="https://wa.me/<?=$waNumber?>?text=<?=$receiptMessage?>"
                   target="_blank" rel="noopener">
                    Notify RACO on WhatsApp
                </a>
            </div>

        </div>
    </section>


    <!-- FINAL CTA -->
    <section class="sp-final">
        <div class="sp-wrap">

            <span class="sp-label">Be a part of the mission</span>

            <h2>Together, we can create more opportunities.</h2>

            <p>
                Whether you give, volunteer, donate materials or partner
                with us, your support helps RACO continue serving children,
                families and communities in need.
            </p>

            <div class="sp-actions">

                <a href="https://wa.me/<?=$waNumber?>?text=<?=$donationMessage?>"
                   class="sp-btn sp-btn-primary"
                   target="_blank" rel="noopener">
                    Support RACO
                </a>

                <a href="https://wa.me/<?=$waNumber?>?text=<?=$generalMessage?>"
                   class="sp-btn sp-btn-outline"
                   target="_blank" rel="noopener">
                    Volunteer or Partner
                </a>

            </div>

        </div>
    </section>

</div>


<script>
document.addEventListener('click', async function(event) {
    const button = event.target.closest('.support-page .sp-copy');

    if (!button) return;

    const accountNumber = button.getAttribute('data-copy');
    const status = button.parentElement.querySelector('.sp-copy-status');

    try {
        if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(accountNumber);
        } else {
            const temporaryInput = document.createElement('textarea');
            temporaryInput.value = accountNumber;
            temporaryInput.style.position = 'fixed';
            temporaryInput.style.opacity = '0';

            document.body.appendChild(temporaryInput);
            temporaryInput.select();

            const copied = document.execCommand('copy');
            temporaryInput.remove();

            if (!copied) {
                throw new Error('Copy failed');
            }
        }

        button.textContent = 'Copied!';
        status.textContent = 'Account number copied successfully.';

        setTimeout(function() {
            button.textContent = 'Copy Account Number';
            status.textContent = '';
        }, 2500);

    } catch (error) {
        status.textContent = 'Unable to copy. Please select the number manually.';
    }
});
</script>

<?php require 'includes/footer.php'; ?>
