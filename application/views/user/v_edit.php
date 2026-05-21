<div class="container-fluid">
    <div class="row page-titles">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="javascript:void(0)"> Utilizadór sira</a></li>
            <li class="breadcrumb-item active"><a href="javascript:void(0)"> Edita Utilizadór sira</a></li>
        </ol>
    </div>
    <!-- row -->
    <div class="row">
        <div class="col-xl-7">
            <div class="card  card-bx m-b30">
                <div class="card-header" style="background-color: #008000;">
                    <h6 class="title text-white">Edita Utilizadór sira</h6>

                </div>
                <form class="profile-form" action="<?php echo base_url().'user/update'?>" method="post" enctype="multipart/form-data">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-12 mb-3">
                                <label class=" form-label required">Naran</label>
                                <input type="hidden" name="id_user" class="form-control"
                                    placeholder="id user" value="<?= encrypt_url($data['id_user']) ?>" required="">
                                <input type="text" name="nama_user" class="form-control"
                                    placeholder="Naran" value="<?= $data['nama_user'] ?>" required="">
                            </div>

                            <div class="col-sm-12 mb-3">
                                <label class=" form-label required">Naran Uzuáriu</label>
                                <input type="text" name="username_user" class="form-control"
                                    placeholder="Naran Uzuáriu" value="<?= $data['username_user'] ?>" required="">
                            </div>

                            <div class="col-sm-12 mb-3">
                                <label class=" form-label required">Liafuan-xave sira</label>
                                <input type="password" name="password_user" class="form-control"
                                    placeholder="Liafuan-xave sira" value="<?= $data['password_user'] ?>" required="">
                            </div>

                            <div class="col-sm-12 mb-3">
                                <label class=" form-label required" for="exampleInputEmail1">Nivel Utilizadór</label>
                                    <select id="level_user" name="level_user" class="form-control" required>
                                        <option value="<?= $data['level_user'] ?>"><?= $data['level_user'] ?></option>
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