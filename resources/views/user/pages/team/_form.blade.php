<div class="card-body">
    <div class="form-group">
        <x-form.input type="text" id="name" name="name" :value="$member->name" placeholder="Enter Name"
            label="Enter User Name" />
    </div>

    <div class="form-group">
        <x-form.input type="email" id="email" name="email" :value="$member->email" placeholder="Enter Email"
            label="Enter User Email" />
    </div>

    <div class="form-group">
        <x-form.input type="password" id="password" name="password" :value="''" placeholder="Enter Password"
            label="Enter Password" />
    </div>

    <div class="form-group">
        <x-form.input type="password" id="password_confirmation" name="password_confirmation" :value="''" placeholder="Confirm Password"
            label="Confirm Password" />
    </div>
</div>