{{-- Shared by add and edit. Gets: $errors, $values, $levels, $buttonText, $currentImage --}}
@if (count($errors) > 0)
  <ul class="errors" role="alert">
    @foreach ($errors as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
@endif

<form class="crud-form" method="post" enctype="multipart/form-data">
  <label for="title">Title</label>
  <input type="text" id="title" name="title" maxlength="100" value="{{ $values['title'] }}">

  <label for="description">Description</label>
  <textarea id="description" name="description" rows="4" maxlength="255">{{ $values['description'] }}</textarea>

  <label for="link">Link to start learning</label>
  <input type="text" id="link" name="link" maxlength="255" placeholder="https://..." value="{{ $values['link'] }}">

  <div class="form-row">
    <div>
      <label for="length_weeks">Length (weeks)</label>
      <input type="number" id="length_weeks" name="length_weeks" inputmode="numeric" value="{{ $values['length_weeks'] }}">
    </div>
    <div>
      <label for="modules">Modules</label>
      <input type="number" id="modules" name="modules" inputmode="numeric" value="{{ $values['modules'] }}">
    </div>
  </div>

  <label for="level_id">Level</label>
  <select id="level_id" name="level_id">
    <option value="">-- Choose a level --</option>
    @foreach ($levels as $level)
      <option value="{{ $level['level_id'] }}" @if ((string) $level['level_id'] === (string) $values['level_id']) selected @endif>
        {{ $level['level_name'] }}
      </option>
    @endforeach
  </select>

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  @if (!empty($currentImage))
    <div class="current-image">
      <img src="{{ $currentImage }}" alt="Current course image">
      <span>Current image. Choose a new file only if you want to replace it.</span>
    </div>
  @endif
  <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
  @if (count($errors) > 0)
    <p class="form-hint">If you chose an image, please choose it again. Browsers cannot keep a file after an error.</p>
  @endif

  <div class="form-actions">
    <button class="btn btn-dark" type="submit">{{ $buttonText }}</button>
    <a href="courses.php">Cancel</a>
  </div>
</form>
