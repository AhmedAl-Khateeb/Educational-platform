<form action="{{ route('assignment.store', $lesson->id) }}" method="POST">
    @csrf
    <input type="text" name="title" placeholder="عنوان الواجب">
    <textarea name="description" placeholder="وصف الواجب"></textarea>
    <input type="date" name="deadline">

    <label>اختر أسئلة من بنك الأسئلة</label>
    @foreach($questions as $q)
        <input type="checkbox" name="questions[]" value="{{ $q->id }}"> {{ $q->title }} <br>
    @endforeach

    <button type="submit">حفظ الواجب</button>
</form>
