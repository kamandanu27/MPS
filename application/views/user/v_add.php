<div class="container-fluid">
    <div class="row page-titles">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="javascript:void(0)"> Utilizadór sira</a></li>
            <li class="breadcrumb-item active"><a href="javascript:void(0)"> Plus Utilizadór sira</a></li>
        </ol>
    </div>
    <!-- row -->
    <div class="row">
        <div class="col-xl-7">
            <div class="card  card-bx m-b30">
                <div class="card-header" style="background-color: #008000;">
                    <h6 class="title text-white">Plus Utilizadór sira</h6>

                </div>
                <form class="profile-form" action="<?php echo base_url().'user/insert'?>" method="post" enctype="multipart/form-data" autocomplete="false">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-12 mb-3">
                                <label class=" form-label required">Naran</label>
                                <input type="text" name="nama_user" class="form-control"
                                    placeholder="Naran" required="">
                            </div>

                            <div class="col-sm-12 mb-3">
                                <label class=" form-label required">Naran Uzuáriu</label>
                                <input type="text" name="username_user" class="form-control"
                                    placeholder="Naran Uzuáriu" required="" autocomplete="new-text" >
                            </div>

                            <div class="col-sm-12 mb-3">
                                <label class=" form-label required">Password</label>
                                <input type="password" name="password_user" class="form-control"
                                    placeholder="Password User" required="" autocomplete="new-password">
                            </div>

                            <div class="col-sm-12 mb-3">
                                <label class=" form-label required" for="exampleInputEmail1">Nivel Uzuáriu</label>
                                    <select class="form-control" id="level_user" name="level_user">
                                        <option value="">- Hili -</option>
                                        <option value="Admin">Admin</option>
                                        <option value="User">User</option>
                                    </select>
                            </div>

                        </div>
                    </div>
                    <div class="card-footer justify-content-left">
                        <a href="<?= base_url() ?>user" class="btn btn-warning" style="margin: 5px;">Fila fali</a>
                        <button type="submit" class="btn btn-primary">Submete</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>