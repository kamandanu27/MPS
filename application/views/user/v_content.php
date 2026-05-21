<!-- row -->
<div class="container-fluid">
    <div class="row page-titles">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="javascript:void(0)"> Dashboard</a></li>
            <li class="breadcrumb-item active"><a href="javascript:void(0)"> <?= $judul ?></a></li>
        </ol>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header flex-wrap">
                    <h4 class="card-title"><?= $judul ?></h4>
                    <a href="<?= base_url() ?>user/add" class="btn btn-primary me-3 mt-2 mt-sm-0"><i
                            class="fa fa-plus"></i> Plus </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive ticket-table ">
                        <table id="example" class="display dataTablesCard" width="100%">
                            <thead>
                                <tr>

                                    <th>No.</th>
                                    <th>Naran</th>
                                    <th>Naran Uzuáriu</th>
                                    <th>Nivel sira</th>
                                    <th width="10%">Asaun</th>

                                </tr>
                            </thead>
                            <tbody>
                            <?php $no=1; foreach($data as $row){?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $row->nama_user ?></td>
                                    <td><?= $row->username_user ?></td>
                                    <td><?= $row->level_user ?></td>
                                    <td>
                                    
                                    <a href="<?= base_url(); ?>user/edit/<?= encrypt_url($row->id_user) ?>" class="btn btn-xs btn-warning" id="<?= $row->id_user ?>"><i class="fa fa-edit"></i> </a>

                                    <a user="submit" class="btn btn-danger btn-xs btnhapus" data-id="<?= encrypt_urldua($row->id_user) ?>"><i class="fa fa-trash"></i></a></td>
                                    
                                    
                                </tr>
                            <?php } ?> 
                                
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>