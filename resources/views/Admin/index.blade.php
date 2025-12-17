@extends('layouts.admin')
@section('title', 'Admin Dashboard')


@section('content')
            <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">About Me</h6>

        </div>
        <div class="card-body">

                               @if ($message = Session::get('success'))
                            <div class="alert alert-success">
                                <p>{{ $message }}</p>
                            </div>
                        @endif

                        

                      

                        <form action="{{ route('about.update', $about->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="form-group row">
                                <label class="col-4 col-form-label" for="description">Description</label>
                                <div class="col-8">
                                    <input id="description" name="description" type="text" class="form-control"
                                        value="{{ $about->description }}">
                                    @error('description')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="skill1" class="col-4 col-form-label">Skill 1</label>
                                <div class="col-8">
                                    <input id="skill1" name="skill1" type="text" class="form-control"
                                        value="{{ $about->skill1 }}">
                                    @error('skill1')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="skill2" class="col-4 col-form-label">Skill 2</label>
                                <div class="col-8">
                                    <input id="skill2" name="skill2" type="text" class="form-control"
                                        value="{{ $about->skill2 }}">
                                    @error('skill2')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="skill3" class="col-4 col-form-label">Skill 3</label>
                                <div class="col-8">
                                    <input id="skill3" name="skill3" type="text" class="form-control"
                                        value="{{ $about->skill3 }}">
                                    @error('skill3')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="skill4" class="col-4 col-form-label">Skill 4</label>
                                <div class="col-8">
                                    <textarea id="skill4" name="skill4" cols="40" rows="5"
                                        class="form-control">{{ $about->skill4 }}</textarea>
                                    @error('skill4')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                                                        <div class="form-group row m">
                                                        <label for="image" class="col-4 col-form-label">Preview Image</label>
                                                        <div class="col-8">
                                                                <img src="{{ asset("images/about/".$about->image) }}" alt="About image" class="img-thumbnail" style="width: 200px; height: 200px;">
                                                        </div>
                                                    </div>
                        <div class="form-group row ">
                          <label for="image" class="col-4 col-form-label">Image</label>
                          <div class="col-8">
                            <input id="image" name="image" type="file" class="form-control">
                            @error('image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                          </div>
                        </div>
                            <div class="form-group row">
                                <div class="offset-4 col-8">
                                    <button name="submit" type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </div>
                        </form>
            
        </div>
    </div>

@endsection