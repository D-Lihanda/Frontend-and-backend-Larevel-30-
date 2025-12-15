<x-layout>
  <x-page-heading>New Job</x-page-heading>

  <x-forms.form method="POST" action="/jobs" >
    <x-forms.input label="Titel" name="title" placeholder="CEO"/>
    <x-forms.input label="Salary" name="salary" placeholder="$90,000USD"/>
    <x-forms.input label="Loaction" name="location" placeholder="Winter Park, Florida"/>

    <x-forms.select label="schedule" name="schedule" >
      <option>Part Time</option>
      <option>Full Time</option>
    </x-forms.select>

    <x-forms.input label="URL" name="url" placeholder="https://www.swaniawski.com/quasi-aut-inventore-sint-aliquid-assumenda-nemo-sequi"/>
    <x-forms.checkbox label="Feature (costs Extra)" name="featured"/>

    <x-forms.divider/>

    <x-forms.input label="Tags (comma separated)" name="tags" placeholder="Laracast, Video Editor"/>

    <x-forms.button>Publish</x-forms.button>
  </x-forms.form>
</x-layout>