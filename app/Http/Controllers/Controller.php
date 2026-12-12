<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;

abstract class Controller
{
    /**
     * Виконує дію з БД і перетворює помилки тригерів (SIGNAL 45000)
     * та порушення обмежень на зрозумілі повідомлення для користувача.
     */
    protected function attempt(callable $action, string $success, string $redirectTo)
    {
        try {
            $action();
        } catch (QueryException $e) {
            return back()->withInput()->withErrors(['db' => self::dbMessage($e)]);
        }
        return redirect($redirectTo)->with('status', $success);
    }

    public static function dbMessage(QueryException $e): string
    {
        $code = $e->errorInfo[1] ?? null;
        $msg = $e->errorInfo[2] ?? $e->getMessage();
        return match ($code) {
            1451 => 'Запис неможливо видалити: на нього посилаються інші дані.',
            1062 => 'Запис з таким значенням уже існує.',
            3819 => 'Порушено обмеження цілісності: ' . $msg,
            default => $msg,
        };
    }
}
