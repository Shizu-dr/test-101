<x-app-layout>
    <x-slot name="header">{{ __('Manage Customer') }}</x-slot>
    <x-slot name="subHeader">{{ __('You Can Manage your customer and register new customer here') }}</x-slot>

    <div class="nk-block">
        <div class="row g-gs">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-inner">
                        <span style="float: right">
                            <button class="btn btn-primary btn-round" data-bs-toggle="modal" data-bs-target="#registration">
                                <em class="icon ni ni-plus-circle"></em>&ensp;
                                Register New Customer
                            </button>
                        </span>
                        <table class="datatable-init table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th width="20" >#</th>
                                    <th>Customer Name</th>
                                    <th>Phone number</th>
                                    <th>Email Address</th>
                                    <th>CompleteAddress</th>
                                    <th width="100" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade " tabindex="-1" role="dialog" id="registration">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <a href="#" class="close" data-bs-dismiss="modal">
                    <em class="icon ni ni-cross-sm"></em>
                </a>
                <div class="modal-body ">
                    <h1 class="nk-block-title page-title ">
                        Register New Customers
                    </h1>
                    <hr class="mt-2 mb-2">
                   
                    <form action="{{ route('customer.save') }}" method="POST">
                        @csrf

                        <!-- First Name -->
                        <div class="row mt-2 align-center">
                            <div class="col-lg-5">
                                <div class="form-group">
                                    <label class="formlabel" for="inp_fn">First Name<b
                                        class="text-danger">*</b></label>
                                    <span class="form-note">Specify the First Name here.</span>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="form-control-wrap">
                                    <div class="form-icon form-icon-right">
                                        <em class="icon ni ni-info"></em>
                                    </div>
                                    <input type="text" class="form-control" name="inp_fn" id="inp_fn"
                                    placeholder="Enter First Name Here...." required>
                                </div>
                            </div>
                        </div>

                        <!-- Last Name -->
                        <div class="row mt-2 align-center">
                            <div class="col-lg-5">
                                <div class="form-group">
                                    <label class="formlabel" for="inp_ln" >Last Name<b
                                        class="text-danger">*</b></label>
                                    <span class="form-note">Specify the Last Name here.</span>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="form-control-wrap">
                                    <div class="form-icon form-icon-right">
                                        <em class="icon ni ni-info"></em>
                                    </div>
                                    <input type="text" class="form-control" name="inp_ln" id="inp_ln"
                                    placeholder="Enter Last Name Here...." required>
                                </div>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="row mt-2 align-center">
                            <div class="col-lg-5">
                                <div class="form-group">
                                    <label for="inp_email" class="formlabel">Email<b
                                        class="text-danger">*</b></label>
                                    <span class="form-note">Specify the Email Address here.</span>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="form-control-wrap">
                                    <div class="form-icon form-icon-right">
                                        <em class="icon ni ni-mail"></em>
                                    </div>
                                    <input type="email" class="form-control" name="inp_email" id="inp_email"
                                    placeholder="Enter Email Here...." required>
                                </div>
                            </div>
                        </div>

                        <!-- Phone Number -->
                        <div class="row mt-2 align-center">
                            <div class="col-lg-5">
                                <div class="form-group">
                                    <label for="inp_phone" class="formlabel">Phone Number<b
                                        class="text-danger">*</b></label>
                                    <span class="form-note">Specify the phone number here.</span>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="form-control-wrap">
                                    <div class="form-icon form-icon-right">
                                        <em class="icon ni ni-call"></em>
                                    </div>
                                    <input type="text" class="form-control" name="inp_phone" id="inp_phone"
                                    placeholder="Enter Phone number Here....">
                                </div>
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="row mt-2 align-center">
                            <div class="col-lg-5">
                                <div class="form-group">
                                    <label for="inp_address" class="formlabel">Address<b
                                        class="text-danger">*</b></label>
                                    <span class="form-note">Specify the Address here.</span>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="form-control-wrap">
                                    <div class="form-icon form-icon-right">
                                        <em class="icon ni ni-map-pin"></em>
                                    </div>
                                    <input type="text" class="form-control" name="inp_address" id="inp_address"
                                    placeholder="Enter Address Here....">
                                </div>
                            </div>
                        </div>

                        <!-- City -->
                        <div class="row mt-2 align-center">
                            <div class="col-lg-5">
                                <div class="form-group">
                                    <label for="inp_city" class="formlabel">City<b
                                        class="text-danger">*</b></label>
                                    <span class="form-note">Specify the City here.</span>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="form-control-wrap">
                                    <input type="text" class="form-control" name="inp_city" id="inp_city"
                                    placeholder="Enter City Here....">
                                </div>
                            </div>
                        </div>

                        <!-- State -->
                        <div class="row mt-2 align-center">
                            <div class="col-lg-5">
                                <div class="form-group">
                                    <label for="inp_state" class="formlabel">State<b
                                        class="text-danger">*</b></label>
                                    <span class="form-note">Specify the State here.</span>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="form-control-wrap">
                                    <input type="text" class="form-control" name="inp_state" id="inp_state"
                                    placeholder="Enter State Here....">
                                </div>
                            </div>
                        </div>

                        <!-- Postal code -->
                        <div class="row mt-2 align-center">
                            <div class="col-lg-5">
                                <div class="form-group">
                                    <label for="inp_postal" class="formlabel">Postal Code<b
                                        class="text-danger">*</b></label>
                                    <span class="form-note">Specify the postal code here.</span>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="form-control-wrap">
                                    <input type="text" class="form-control" name="inp_postal" id="inp_postal"
                                    placeholder="Enter postal Here....">
                                </div>
                            </div>
                        </div>

                        <!-- Country -->
                        <div class="row mt-2 align-center">
                            <div class="col-lg-5">
                                <div class="form-group">
                                    <label for="inp_country" class="formlabel">Country<b
                                        class="text-danger">*</b></label>
                                    <span class="form-note">Specify the Country here.</span>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="form-control-wrap">
                                    <input type="text" class="form-control" name="inp_country" id="inp_country"
                                    placeholder="Enter State Here....">
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                       <div class="row mt-4">
                        <div class="col-lg-5"></div>
                        <div class="col-lg-7">
                            <button type="submit" class="btn btn-primary btn-block">
                                <em class="icon ni ni-save"></em>&ensp; 
                                Submit New Customer
                            </button>
                        </div>
                       </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>