@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">
    <x-alert type="success" />

    <div class="row">
        <div class="col-md-6">
            <form action="{{ route('dashboard.profile.update') }}" method="post">
                @csrf
                @method('patch')
                <div class="card card-primary card-outline">
                    <div class="card-header">
                        <h3 class="card-title">المعلومات الشخصية</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-row">
                            <div class="col-6">
                                <label>الاسم الأول</label>
                                <input type="text" name="first_name" value="{{ old('first_name', $profile->first_name) }}" class="form-control">
                            </div>
                            <div class="col-6">
                                <label>الاسم الأخير</label>
                                <input type="text" name="last_name" value="{{ old('last_name', $profile->last_name) }}" class="form-control">
                            </div>
                        </div>
                        <div class="form-group mt-3">
                            <label>تاريخ الميلاد</label>
                            <input type="date" name="birthday" value="{{ $profile->birthday }}" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>الدولة</label>
                            <select name="country" class="form-control select2">
                                @foreach($countries as $code => $name)
                                <option value="{{ $code }}" @selected($profile->country == $code)>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-md-6">
            <form action="{{ route('dashboard.profile.password') }}" method="post">
                @csrf
                @method('put')
                <div class="card card-warning card-outline">
                    <div class="card-header">
                        <h3 class="card-title">أمان الحساب</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>كلمة المرور الحالية</label>
                            <input type="password" name="current_password" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>كلمة المرور الجديدة</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>تأكيد كلمة المرور</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-warning">تغيير كلمة المرور</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection