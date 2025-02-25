
@extends('layouts.admin')

@section('title', 'Theme Settings')

@section('content')
<div class="container">
    @if (session('success'))
    <p class="alert alert-success">{{ session('success') }}</p>
    @endif
    <h1>Customize Website Theme</h1>

    <form action="{{ url('admin/theme-settings/update') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="primary_color">Primary Color</label>
            <input type="text" name="primary_color" id="primary_color" class="form-control jscolor" value="{{ $theme->primary_color }}">
        </div>

        <div class="form-group">
            <label for="secondary_color">Secondary Color(heading)</label>
            <input type="text" name="secondary_color" id="secondary_color" class="form-control jscolor" value="{{ $theme->secondary_color }}">
        </div>

        <div class="form-group">
            <label for="background_color">Background Color</label>
            <input type="text" name="background_color" id="background_color" class="form-control jscolor" value="{{ $theme->background_color }}">
        </div>

        <div class="form-group">
            <label for="button_color">Button Color(all button)</label>
            <input type="text" name="button_color" id="button_color" class="form-control jscolor" value="{{ $theme->button_color }}">
        </div>

        <div class="form-group">
            <label for="button_color">Text Color(all text)</label>
            <input type="text" name="text_color" id="text_color" class="form-control jscolor" value="{{ $theme->text_color }}">
        </div>

        <div class="form-group">
            <label for="font_style">Font Style</label>
            <select name="font_style" id="font_style" class="form-control">
               
                <option value="Roboto" {{ $theme->font_style == 'Roboto' ? 'selected' : '' }}>Roboto</option>
                <option value="Open Sans" {{ $theme->font_style == 'Open Sans' ? 'selected' : '' }}>Open Sans</option>
                <option value="Lato" {{ $theme->font_style == 'Lato' ? 'selected' : '' }}>Lato</option>
                <option value="Montserrat" {{ $theme->font_style == 'Montserrat' ? 'selected' : '' }}>Montserrat</option>
                <option value="Arial" {{ $theme->font_style == 'Arial' ? 'selected' : '' }}>Arial</option>
                <option value="Poppins" {{ $theme->font_style == 'Poppins' ? 'selected' : '' }}>Poppins</option>
                <option value="Merriweather" {{ $theme->font_style == 'Merriweather' ? 'selected' : '' }}>Merriweather</option>
                <option value="Nunito" {{ $theme->font_style == 'Nunito' ? 'selected' : '' }}>Nunito</option>
                <option value="Raleway" {{ $theme->font_style == 'Raleway' ? 'selected' : '' }}>Raleway</option>
                <option value="Playfair Display" {{ $theme->font_style == 'Playfair Display' ? 'selected' : '' }}>Playfair Display</option>

            </select>
        </div>


        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>
</div>
<style>

</style>
@endsection
