<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

'accepted' => ':Attribute musi zostać zaakceptowany.',
'accepted_if' => ':Attribute musi zostać zaakceptowany, kiedy :other wynosi :value.',
'active_url' => ':Attribute nie jest prawidłowym adresem URL.',
'after' => ':Attribute musi być datą późniejszą niż :date.',
'after_or_equal' => ':Attribute musi być datą późniejszą lub równą :date.',
'alpha' => ':Attribute może zawierać tylko litery.',
'alpha_dash' => ':Attribute może zawierać tylko litery, cyfry, myślniki i podkreślenia.',
'alpha_num' => ':Attribute może zawierać tylko litery i cyfry.',
'array' => ':Attribute musi być tablicą.',
'before' => ':Attribute musi być datą wcześniejszą niż :date.',
'before_or_equal' => ':Attribute musi być datą wcześniejszą lub równą :date.',
'between' => [
    'array' => ':Attribute musi zawierać od :min do :max elementów.',
    'file' => ':Attribute musi mieć rozmiar między :min a :max kilobajtów.',
    'numeric' => ':Attribute musi zawierać się między :min a :max.',
    'string' => ':Attribute musi mieć długość od :min do :max znaków.',
    ],
'boolean' => ':Attribute musi być true lub false.',
'confirmed' => 'Potwierdzenie :attribute nie zgadza się.',
'current_password' => 'Hasło jest nieprawidłowe.',
'date' => ':Attribute nie jest prawidłową datą.',
'date_equals' => ':Attribute musi być datą równą :date.',
'date_format' => ':Attribute nie zgadza się z formatem :format.',
'declined' => ':Attribute musi zostać odrzucony.',
'declined_if' => ':Attribute musi zostać odrzucony, kiedy :other wynosi :value.',
'different' => ':Attribute i :other muszą być różne.',
'digits' => ':Attribute musi składać się z :digits cyfr.',
'digits_between' => ':Attribute musi mieć od :min do :max cyfr.',
'dimensions' => ':Attribute ma nieprawidłowe wymiary obrazu.',
'distinct' => 'Pole :attribute zawiera zduplikowaną wartość.',
'doesnt_end_with' => ':Attribute nie może kończyć się jednym z tych: :values.',
'doesnt_start_with' => ':Attribute nie może zaczynać się jednym z tych: :values.',
'email' => ':Attribute musi być prawidłowym adresem e-mail.',
'ends_with' => ':Attribute musi kończyć się jednym z tych: :values.',
'enum' => 'Wybrany element :attribute jest nieprawidłowy.',
'exists' => 'Wybrany element :attribute jest nieprawidłowy.',
'file' => ':Attribute musi być plikiem.',
'filled' => 'Pole :attribute musi mieć wartość.',
'gt' => [
    'array' => ':Attribute musi mieć więcej niż :value elementów.',
    'file' => ':Attribute musi być większy niż :value kilobajtów.',
    'numeric' => ':Attribute musi być większy niż :value.',
    'string' => ':Attribute musi mieć więcej niż :value znaków.',
    ],
    'gte' => [
'array' => ':Attribute musi mieć :value elementów lub więcej.',
'file' => ':Attribute musi mieć mniej niż :value kilobajtów.',
'numeric' => ':Attribute musi być mniejszy niż :value.',
'string' => ':Attribute musi być mniejszy niż :value znaków.',
],
'image' => ':Attribute musi być obrazem.',
'in' => 'Wybrana wartość :attribute jest nieprawidłowa.',
'in_array' => 'Pole :attribute nie istnieje w :other.',
'integer' => ':Attribute musi być liczbą całkowitą.',
'ip' => ':Attribute musi być poprawnym adresem IP.',
'ipv4' => ':Attribute musi być poprawnym adresem IPv4.',
'ipv6' => ':Attribute musi być poprawnym adresem IPv6.',
'json' => ':Attribute musi być poprawnym ciągiem znaków JSON.',
'lt' => [
'array' => ':Attribute musi mieć mniej niż :value elementów.',
'file' => ':Attribute musi być mniejszy niż :value kilobajtów.',
'numeric' => ':Attribute musi być mniejszy niż :value.',
'string' => ':Attribute musi być krótszy niż :value znaków.',
],
'lte' => [
'array' => ':Attribute nie może mieć więcej niż :value elementów.',
'file' => ':Attribute musi mieć mniej niż lub równo :value kilobajtów.',
'numeric' => ':Attribute musi być mniejszy lub równy :value.',
'string' => ':Attribute musi mieć mniej niż lub równo :value znaków.',
    ],
'mac_address' => ':attribute musi być poprawnym adresem MAC.',
'max' => [
'array' => ':attribute nie może mieć więcej niż :max elementów.',
'file' => ':attribute nie może być większy niż :max kilobajtów.',
'numeric' => ':attribute nie może być większy niż :max.',
'string' => ':attribute nie może być dłuższy niż :max znaków.',
],
'max_words' => ':attribute nie może być dłuższy niż :max słów.',
'max_digits' => ':attribute nie może zawierać więcej niż :max cyfr.',
'mimes' => ':attribute musi być plikiem typu: :values.',
'mimetypes' => ':attribute musi być plikiem typu: :values.',
'min' => [
'array' => ':attribute musi mieć co najmniej :min elementów.',
'file' => ':attribute musi mieć co najmniej :min kilobajtów.',
'numeric' => ':attribute musi być większy lub równy :min.',
'string' => ':attribute musi mieć co najmniej :min znaków.',
],
'min_digits' => ':attribute musi zawierać co najmniej :min cyfr.',
'multiple_of' => ':attribute musi być wielokrotnością liczby :value.',
'not_in' => ':Wybrany atrybut jest nieprawidłowy.',
'not_regex' => ':attribute ma nieprawidłowy format.',
'numeric' => ':attribute musi być liczbą.',
'password' => [
'letters' => ':attribute musi zawierać co najmniej jedną literę.',
'mixed' => ':attribute musi zawierać co najmniej jedną wielką i jedną małą literę.',
'numbers' => ':attribute musi zawierać co najmniej jedną cyfrę.',
'symbols' => ':attribute musi zawierać co najmniej jeden symbol.',
'uncompromised' => 'Podany :attribute pojawił się w wycieku danych. Proszę wybrać inny :attribute.',
],
'present' => 'Pole :attribute musi być obecne.',
'prohibited' => 'Pole :attribute jest zabronione.',
'prohibited_if' => 'Pole :attribute jest zabronione, gdy :other to :value.',
'prohibited_unless' => 'Pole :attribute jest zabronione, chyba że :other jest w :values.',
'prohibits' => 'Pole :attribute zabrania obecności pola :other.',
'regex' => 'Format :attribute jest nieprawidłowy.',
'required' => 'Pole :attribute jest wymagane.',
'required_array_keys' => 'Pole :attribute musi zawierać wpisy dla: :values.',
'required_if' => 'Pole :attribute jest wymagane, gdy :other to :value.',
'required_if_accepted' => 'Pole :attribute jest wymagane, gdy :other jest zaakceptowane.',
'required_unless' => 'Pole :attribute jest wymagane, chyba że :other jest w :values.',
'required_with' => 'Pole :attribute jest wymagane, gdy :values jest obecne.',
'required_with_all' => 'Pole :attribute jest wymagane, gdy wszystkie :values są obecne.',
'required_without' => 'Pole :attribute jest wymagane, gdy :values nie jest obecne.',
'required_without_all' => 'Pole :attribute jest wymagane, gdy żadne z :values nie są obecne.',
'same' => ':attribute i :other muszą się zgadzać.',
'size' => [
'array' => ':attribute musi zawierać :size elementów.',
'file' => ':attribute musi mieć :size kilobajtów.',
'numeric' => ':attribute musi mieć :size.',
'string' => ':attribute musi mieć :size znaków.',
    ],
'starts_with' => ':attribute musi zaczynać się od jednego z następujących: :values.',
'string' => ':attribute musi być ciągiem znaków.',
'timezone' => ':attribute musi być poprawną strefą czasową.',
'unique' => ':attribute został już użyty.',
'uploaded' => ':attribute nie został pomyślnie przesłany.',
'url' => ':attribute musi być poprawnym adresem URL.',
'uuid' => ':attribute musi być poprawnym identyfikatorem UUID.',
'domain' => ':attribute musi być poprawną nazwą domeny.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [],

];
