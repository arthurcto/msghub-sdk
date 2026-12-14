<?php

namespace MsgHub\Resources;

class GroupResource extends BaseResource
{
    /**
     * Lista os grupos de WhatsApp de que o número do workspace participa, em ordem de nome.
     * Use o `jid` como destino em send()/messages()->send().
     *
     * - `participants`: nº de participantes (null se o provedor não informar)
     * - `announce`: true quando só admins podem mandar mensagem no grupo
     * - `is_community`: true para o grupo "pai" de uma comunidade (não recebe mensagens)
     *
     * @return list<array{jid: string, name: string, participants: ?int, announce: bool, is_community: bool}>
     */
    public function all(): array
    {
        return $this->get('groups')['data'] ?? [];
    }

    /**
     * Configuração do repasse de mensagens de grupo (o segredo não volta, só `secret_set`).
     *
     * @return array{url: ?string, jids: list<string>, secret_set: bool}
     */
    public function webhook(): array
    {
        return $this->get('groups/webhook')['data'] ?? [];
    }

    /**
     * Repassa para `$url` o texto das mensagens recebidas nos grupos `$jids`, assinado com
     * HMAC-SHA256 de `$secret` no header `X-Msghub-Signature: sha256=…`. Substitui a lista.
     *
     * @param  list<string>  $jids
     * @return array{url: ?string, jids: list<string>, secret_set: bool}
     */
    public function setWebhook(string $url, string $secret, array $jids): array
    {
        return $this->put('groups/webhook', ['url' => $url, 'secret' => $secret, 'jids' => array_values($jids)])['data'] ?? [];
    }

    /** Desliga o repasse de mensagens de grupo. */
    public function deleteWebhook(): void
    {
        $this->delete('groups/webhook');
    }
}
