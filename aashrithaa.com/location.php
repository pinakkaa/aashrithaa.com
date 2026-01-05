<?php
$title="Krishvi e’Villa Location | Krishvi e’Villa Bangalore";
$description="";
$keywords="";
include 'header.php'
?>

<style>
  p {
    line-height: 27px;
  }
</style>



<main class="pwrapper">

  <section class="banner_sec" style="background-image:url(./img/bgimg.jpg);background-position:center;max-height:320px">

    <div class="container">

      <div class="row">

        <div class="col-lg-8">

          <div class="propname">

            <div class="propname__namelocation">

              <h1 class="">Krishvi e’Villa at Chandapura, Near Electronic City, Bengaluru</h1>



            </div>

          </div>

        </div>

      </div>

    </div>

  </section>



  <section class="pwrapper__pages common-bg">

    <div class="container">

      <div class="row">

        <div class="col-lg-4 order-lg-1">

          <?php
          include 'contact-form.php'
          ?>

        </div>

        <div class="col-lg-8">





          <div class="pr_config prject_heading">

            <h2><a href="#" target="_blank" class="text-gold"><strong class="text-dark">Krishvi e’Villa Located at Chandapura, Near Electronic City, Bengaluru  </strong></a></h2>

          </div>

          <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7782.09574766939!2d77.750553!3d12.775403!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bae71f32a8dc80f%3A0x1b217d348757f1a7!2sKrishvi%20EVilla!5e0!3m2!1sen!2sin!4v1730092109718!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

          <p class="pt-lg-4">
          Located in the desirable heart of Electronic City, Krishvi e’Villa presents an ideal setting for luxury and convenience in South Bengaluru. Perfectly positioned for today’s urban lifestyle, this prime location offers residents seamless access to the area’s major IT hubs, top educational institutions, healthcare centers, and leisure spots—all just a short drive away.
          </p>

          <p class="pt-lg-4">
          Electronic City’s well-developed infrastructure and connectivity options ensure that residents of Krishvi e’Villa have easy access to both work and play. With major tech parks, vibrant shopping destinations, and a variety of dining options nearby, everything you need is at your fingertips.
          </p>
          <p class="pt-lg-4">
          Surrounded by green spaces, Krishvi e’Villa provides the best of both worlds: the calm of suburban living and the dynamic energy of the city. Whether you're commuting to tech corridors or relaxing in peaceful surroundings, this thoughtfully designed community offers a truly unparalleled lifestyle in one of Bengaluru’s most coveted locations.
          </p>

        </div>

      </div>

    </div>

  </section>





































  </section>










  <div class="modal fade" id="modalSchedule" tabindex="-1" role="document" aria-labelledby="modalSchedule" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-zoom" role="document">

      <div class="modal-content">

        <div class="modal-header">

          <button type="button" class="close" data-dismiss="modal" aria-label="Close">

            <span aria-hidden="true">&times;</span>

          </button>

        </div>

        <div class="modal-body" id="sche_id">



          <div class="p-3">

            <div class="form__heading">Enter Your Details</div>

            <div class="messages" id="contact-div" style="display: none;">

              <a href="#" class="closeMessage"></a>

              <p id="post_status"></p>

            </div>

            <form role="form" name="Scheduleform" method="post" action="contact.php">

              <div class="mb-4">

                <input type="text" name="name" class="form-control" placeholder="Enter Your Name" required>

              </div>

              <div class="mb-4">

                <input type="email" name="email" class="form-control" placeholder="Enter email">

              </div>

              <div class="mb-4">

                <div class="input-group">

                  <input type="tel" name="phone" placeholder="Phone No." class="form-control" value="" required>

                </div>



                <input type="hidden" name="message" value="I need to know more about this project" />

              </div>

              <input type="submit" name="Submit" class="btn btn-primary btn-block" value="Submit">

            </form>

          </div>

        </div>

      </div>

    </div>

  </div>

  </div>

</main>





<!--- Footer Starts--->

<?php
include 'footer.php';
?>