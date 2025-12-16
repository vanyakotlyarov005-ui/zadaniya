<?php

class InvalidAmountException extends Exception
{
    public function __construct(string $message = "Недопустимая сумма: сумма должна быть положительной.")
    {
        parent::__construct($message);
    }
}
?>

<?php

class InsufficientFundsException extends Exception
{
    public function __construct(string $message = "Недостаточно средств на счете.")
    {
        parent::__construct($message);
    }
}
?>

<?php

require_once 'InvalidAmountException.php';
require_once 'InsufficientFundsException.php';

class BankAccount
{
    private float $balance;

    public function __construct(float $initialBalance)
    {
        if ($initialBalance < 0) {
            throw new InvalidAmountException("Начальный баланс не может быть отрицательным.");
        }
        $this->balance = $initialBalance;
    }

    public function getBalance(): float
    {
        return $this->balance;
    }

    public function deposit(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidAmountException("Сумма пополнения должна быть положительной.");
        }
        $this->balance += $amount;
    }

    public function withdraw(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidAmountException("Сумма снятия должна быть положительной.");
        }
        if ($amount > $this->balance) {
            throw new InsufficientFundsException("Недостаточно средств для снятия {$amount}. Текущий баланс: {$this->balance}.");
        }
        $this->balance -= $amount;
    }
}
?>

<?php

require_once 'BankAccount.php';

try {
    // Создаем счет с начальным балансом 100
    $account = new BankAccount(100.0);
    echo "Создан счет. Баланс: " . $account->getBalance() . "\n\n";

    // Успешное пополнение
    $account->deposit(50.0);
    echo "Пополнение на 50. Новый баланс: " . $account->getBalance() . "\n";

    // Успешное снятие
    $account->withdraw(30.0);
    echo "Снятие 30. Новый баланс: " . $account->getBalance() . "\n\n";

    // Попытка снять больше, чем есть
    $account->withdraw(200.0);
} catch (InsufficientFundsException $e) {
    echo "Ошибка: " . $e->getMessage() . "\n\n";
} catch (InvalidAmountException $e) {
    echo "Ошибка: " . $e->getMessage() . "\n\n";
}

try {
    // Попытка пополнить на ноль — недопустимо
    $account->deposit(0);
} catch (InvalidAmountException $e) {
    echo "Ошибка: " . $e->getMessage() . "\n\n";
}

try {
    // Попытка создать счет с отрицательным балансом
    $badAccount = new BankAccount(-10);
} catch (InvalidAmountException $e) {
    echo "Ошибка при создании счета: " . $e->getMessage() . "\n\n";
}

try {
    // Попытка снять отрицательную сумму
    $account->withdraw(-20);
} catch (InvalidAmountException $e) {
    echo "Ошибка: " . $e->getMessage() . "\n";
}