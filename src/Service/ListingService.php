<?php
declare(strict_types=1);

final class ListingService
{
    /** @var array<string, Listing> */
    private array $items = [];

    public function add(Listing $l): void { $this->items[$l->id()] = $l; }
    /** @return array<string, Listing> */
    public function all(): array { return $this->items; }


    public function publish(string $id): void {$this->items[$id]->publish(); }
    public function archive(string $id): void { $this->items[$id]->archive(); }
    public function reserve(string $id): void { $this->items[$id]->reserve(); }
    public function sell(string $id): void { $this->items[$id]->sell(); }

    /** @return array<Listing> */ //ordenados por status-precio-titulo
    public function sorted(): array
    {
        $arr = $this->items;
        $ids = array_keys($arr);
        $rank = fn(string $s) => match ($s) {
            Listing::PUBLISHED => 0,
            Listing::RESERVED => 1,
            Listing::SOLD => 2,
            Listing::ARCHIVED => 3,
            default => 4, // DRAFT
        };

        for ($i = 1; $i < count($ids); $i++) {
            $k = $ids[$i];
            $j = $i - 1;
            while ($j >= 0) {
                $a = $arr[$ids[$j]];
                $b = $arr[$k];
                $cmp = ($rank($a->status()) <=> $rank($b->status()))
                ?: ($a->property()->price() <=> $b->property()->price())
                ?: strcmp($a->property()->title(), $b->property()->title());
                if ($cmp <= 0) break; // estable
                $ids[$j + 1] = $ids[$j];
                $j--;
            }
            $ids[$j + 1] = $k;
        }
        $out = [];
        foreach ($ids as $id) $out[] = $arr[$id];
        return $out;
    }

}
