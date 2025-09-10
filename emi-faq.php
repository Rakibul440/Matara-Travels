<?php 
 include 'dir.php';
 include $dir."/include/connection.php";
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Frequently Asked Questions || Maa Tara Travels</title>
      <?php include 'includes/stylesheet.php'?>
   </head>
   <body>
      <!-- <div id="preloader">
         <div id="status"></div>
      </div> -->
      <?php include 'includes/header.php'?>
      <section class="breadcrumb-main" style="background-image: url(images/web/breadcrumb.jpg);">
         <div class="breadcrumb-outer pt-5">
            <div class="container">
                <div class="breadcrumb-content d-md-flex align-items-center pt-5 justify-content-center">
                    <h2 class="mb-0">Frequently Asked Questions</h2>
                    <!-- <nav aria-label="breadcrumb">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">About Us</li>
                        </ul>
                    </nav> -->
                </div>
            </div>
         </div>
         <div class="dot-overlay"></div>
      </section>
      <section class="about-us">
        <div class="container">
            <div class="about-image-box">
                <div class="row d-flex align-items-center justify-content-between">
                    <div class="col-lg-12 col-sm-12">
                        <div class="accrodion-grp faq-accrodion mb-4 pkg_accrdn" data-grp-name="faq-accrodion">
                            <div class="accrodion active">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>Do you charge a cancellation fee?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                            Maa Tara Travels charges a small fee on cancellations.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>How much amount can I finance?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                            Your travel loan amount can be anywhere between Rs.10,000-Rs.10,00,000. It is usually calculated at max. 80% of the Trip Value.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>Can I apply for Monthly Payment Plan over the phone?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                            Unfortunately, we do not take applications over the phone. Please visit our office or one of our travel partners to apply.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>How do I participate in Monthly Payment Plan?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                            You can avail Pay in Parts option through us or our travel partner. If he has not partnered with Maa Tara Travels please ask him to do so.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>When does interest start to accrue?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                            Interest begins to accrue the day your loan originates.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>What kind of travel can I buy from Monthly Payment Plan?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                            Our travel provider partners sell everything from flights, to vacation packages, from hotels to cruises, and they make monthly payment plan available for a broad range of ancillary products and travel purchases.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>Can I make other changes to travel I made with Monthly Payment Plan?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                            Any travel-related changes would need to be discussed with your travel provider directly. The effect of any changes to your travel arrangements on your loan balance will depend upon the nature, type and monetary amounts involved in the changes made
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>Why is my first payment different from my remaining payments?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                            Your first payment also includes a down payment for your travel purchased along with the first monthly payment amount. That is why, it’s different.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>Can I make additional payments?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                            Yes, Maa Tara Travels allows you to make additional payments.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>If I make additional monthly payment, will my monthly payment change?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                            Your monthly payment will not change, but the amount of the last payment and the duration of your loan will be reduced
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>Where can I review my monthly payment plan details?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                            Send us an email on the id support@sankash.in & we will be happy to help you.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>How do I make my Monthly Payments?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                            All the monthly payments will be directly debited from the registered bank account.<br>
                                            In case the monthly payment is not debited directly, our team will contact you and send you a payment link for the same.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>Are there any penalties for paying off my pending trip-amount early?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                            Yes, please check with our customer service team
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>Can I make changes to the form of payment I’m using to make my monthly payments?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                            Sorry, you cannot change the form of payment, EMI will be directly debited from the bank account.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>Will Maa Tara Travels send me payment reminders?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                            Yes. We or our parent organization will send you reminders via both email and text messages before your due monthly payment.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>When are my monthly payments due?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                            Your monthly payments are due on 5th of every month, starting from the month post which loan is disbursed.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>What happens if I don’t pay?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                            We or our parent organization reserves the right to report payment delinquencies of 30 days or longer to one or more consumer reporting agencies in accordance with applicable law.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>Is this Loan based on my CIBIL score? Is this process safe/legal?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                            Yes, as all of our financial partners are RBI registered
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>I am 60, retired but getting pension, can I apply?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                           No, the applicant's age has to be less than 57 and should be in service i,e. earning member
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>I am an NRI or I am in the armed forces, can I apply?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                           NO.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>What if I am not eligible?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                           The applicant can opt for a co-applicant who can be your friends or family members.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>Is it necessary that the applicant has to travel?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                           No, the applicant need not be the traveler & the traveler need not be the applicant
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>What documents do you need?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                           For Salaried: PAN CARD, ANY ONE ADDRESS PROOF (AADHAR, PASSPORT, DRIVING LICENCE, VOTER ID ETC., BANK STATEMENT AT LEAST SIX MONTHS (Salary account), Salary Slips – Last 3 months <br>
                                           For Self-Employed: PAN CARD (PERSONAL), ANY ONE ADDRESS PROOF (AADHAR, PASSPORT, DRIVING LICENCE, VOTER ID ETC, BANK STATEMENT AT LEAST SIX MONTHS (Primary income account) ITR last 2 years
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>Do you have interest free EMI?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                           Yes, when you opt for a 6 months tenure, anything more than that will be charged interest starting from 1% per month
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>Are there any other charges applicable?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                           Yes, a nominal Processing Fee (Attached) & Loan Protector insurance will be charged but that also will be converted as EMIs. No hidden charges
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>How long does it take to check if my loan is approved/rejected?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                           24 Hours max
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>Can I opt EMI for the entire package?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                           Yes, the applicant has all the rights to decide what amount he wants the loan for. It could be less/more than the package value depending on the eligibility
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accrodion">
                                <div class="accrodion-title">
                                    <h5 class="mb-0"><span>What is the charge if I want to pre-close the Loan?</span></h5>
                                </div>
                                <div class="accrodion-content" style="display: block;">
                                    <div class="inner">
                                        <p>
                                           There are NO charges for pre-closure. The applicant can close the loan whenever he wants within the committed tenure.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </section>
      <?php include 'includes/footer.php'?>
      <div id="back-to-top">
         <a href="#"></a>
      </div>
      <?php include 'includes/js.php'?>
      <script src="js/custom-accordian.js"></script>
   </body>
</html>