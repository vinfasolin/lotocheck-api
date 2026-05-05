<?php

namespace App\Services\Lottery\Rules;

use App\DTOs\PrizeMatchData;
use App\Enums\LotteryTypeEnum;
use App\Services\Lottery\Contracts\LotteryRule;
use App\Support\NumberNormalizer;
use InvalidArgumentException;

abstract class AbstractLotteryRule implements LotteryRule
{
    public function label(): string
    {
        return $this->type()->label();
    }

    public function minNumbers(): int
    {
        return (int) config("lottery.types.{$this->type()->value}.min_numbers");
    }

    public function maxNumbers(): int
    {
        return (int) config("lottery.types.{$this->type()->value}.max_numbers");
    }

    public function minValue(): int
    {
        return (int) config("lottery.types.{$this->type()->value}.min_value");
    }

    public function maxValue(): int
    {
        return (int) config("lottery.types.{$this->type()->value}.max_value");
    }

    public function prizeHits(): array
    {
        return config("lottery.types.{$this->type()->value}.prize_hits", []);
    }

    public function validateNumbers(array $numbers): void
    {
        $normalizedNumbers = $this->normalizeNumbersForValidation($numbers);
        $count = count($normalizedNumbers);

        if ($count !== count(array_unique($normalizedNumbers))) {
            throw new InvalidArgumentException('O jogo não pode conter números repetidos.');
        }

        if ($count < $this->minNumbers() || $count > $this->maxNumbers()) {
            throw new InvalidArgumentException(sprintf(
                '%s exige entre %d e %d números.',
                $this->label(),
                $this->minNumbers(),
                $this->maxNumbers(),
            ));
        }

        foreach ($normalizedNumbers as $number) {
            $int = (int) $number;

            if ($int < $this->minValue() || $int > $this->maxValue()) {
                throw new InvalidArgumentException(sprintf(
                    '%s aceita apenas números entre %s e %s.',
                    $this->label(),
                    str_pad((string) $this->minValue(), 2, '0', STR_PAD_LEFT),
                    str_pad((string) $this->maxValue(), 2, '0', STR_PAD_LEFT),
                ));
            }
        }
    }

    public function compare(array $playedNumbers, array $drawnNumbers): PrizeMatchData
    {
        $playedNumbers = NumberNormalizer::normalizeList($playedNumbers);
        $drawnNumbers = NumberNormalizer::normalizeList($drawnNumbers);
        $hitNumbers = array_values(array_intersect($playedNumbers, $drawnNumbers));
        $hitsCount = count($hitNumbers);
        $hasPrize = in_array($hitsCount, $this->prizeHits(), true);

        return new PrizeMatchData(
            hitNumbers: $hitNumbers,
            hitsCount: $hitsCount,
            hasPrize: $hasPrize,
            prizeLabel: $hasPrize ? $this->formatPrizeLabel($hitsCount) : null,
        );
    }

    protected function formatPrizeLabel(int $hitsCount): string
    {
        return $hitsCount === 1 ? '1 acerto' : "{$hitsCount} acertos";
    }

    /**
     * Normaliza os números apenas para validação, preservando duplicados.
     *
     * Isso evita que uma lista como ["08", "08", "27"] tenha o duplicado
     * removido antes da validação e gere uma mensagem incorreta de quantidade.
     *
     * @param array<int, int|string> $numbers
     *
     * @return array<int, string>
     */
    private function normalizeNumbersForValidation(array $numbers): array
    {
        return array_values(array_map(
            static fn (int|string $number): string => str_pad((string) ((int) $number), 2, '0', STR_PAD_LEFT),
            $numbers,
        ));
    }

    abstract public function type(): LotteryTypeEnum;
}