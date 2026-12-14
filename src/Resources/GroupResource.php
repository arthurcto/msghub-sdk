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
}
