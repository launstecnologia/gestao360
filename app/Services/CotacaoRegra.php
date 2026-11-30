<?php

declare(strict_types=1);

namespace App\Services;

final class CotacaoRegra
{
    /**
     * Agrupa por CPF + referência do imóvel.
     * Pré-aprovação usa a menor parcela. Recusa no mesmo grupo é anulada.
     * Se todas as parcelas do grupo forem recusadas, conta uma recusa.
     *
     * @param list<array{cpf:string,imovel:string,recusada:bool,valor_parcela:float|int}> $linhas
     * @return array{pre_aprovados:int,recusados:int,valor_pre_aprovados:float,valor_recusados:float}
     */
    public function resumir(array $linhas): array
    {
        $grupos = [];
        foreach ($linhas as $linha) {
            $chave = $this->chave((string) ($linha['cpf'] ?? ''), (string) ($linha['imovel'] ?? ''));
            $grupos[$chave][] = $linha;
        }

        $pre = 0;
        $rec = 0;
        $valorPre = 0.0;
        $valorRec = 0.0;
        foreach ($grupos as $itens) {
            $aprovadas = array_values(array_filter(
                $itens,
                static fn (array $item): bool => empty($item['recusada'])
            ));
            if ($aprovadas !== []) {
                $pre++;
                $valorPre += $this->menorParcela($aprovadas);
                continue;
            }
            $rec++;
            $valorRec += $this->menorParcela($itens);
        }

        return [
            'pre_aprovados' => $pre,
            'recusados' => $rec,
            'valor_pre_aprovados' => round($valorPre, 2),
            'valor_recusados' => round($valorRec, 2),
        ];
    }

    /**
     * @param list<array<string, mixed>> $itens
     */
    private function menorParcela(array $itens): float
    {
        $valores = array_map(
            static fn (array $item): float => (float) ($item['valor_parcela'] ?? 0),
            $itens
        );

        return $valores === [] ? 0.0 : min($valores);
    }

    private function chave(string $cpf, string $imovel): string
    {
        $doc = preg_replace('/\D+/', '', $cpf) ?? '';
        $ref = mb_strtolower(trim($imovel));
        $ref = preg_replace('/\s+/', ' ', $ref) ?? $ref;

        return $doc . '|' . $ref;
    }
}
