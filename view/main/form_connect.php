<div id="main2" class="container main">
  <div class="row">
    <div class="col-xs-12 col-sm-8">
      <form action="controller/main/controller_form.php" method="POST" class="form-horizontal connect_form">
        <!--Interface de connection-->
        <div class="connect_form_div">
          <h1 class="text-center h1_title">Interface de connexion</h1>
          <div class="form-group">
            <label for="inputEmail3" class="col-sm-3 control-label">Pseudo</label>
            <div class="col-sm-9">
              <input type="text" name="mail_connect" class="form-control control_border" id="inputEmail3" placeholder="Pseudo">
            </div>
          </div>
          <div class="form-group">
            <label for="inputPassword3" class="col-sm-3 control-label">Code</label>
            <div class="col-sm-9">
              <input type="password" name="password_connect" class="form-control control_border" id="inputPassword3" placeholder="Mot de passe">
            </div>
          </div>
          <div class="form-group">
            <div class="col-sm-offset-3 col-sm-10">
                <input  type="submit" name="submit_connect" class="btn btn-info" id="submit_connect" value="Connecter">
            </div>
          </div>
        </div>
      </form>
    </div>
    <div class="col-xs-hide col-sm-4 brand_connect"></div>
  </div>
</div>