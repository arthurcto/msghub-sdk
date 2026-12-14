<?php

namespace MsgHub\Tests;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use MsgHub\Exceptions\MsgHubException;
use MsgHub\MsgHubClient;
use PHPUnit\Framework\TestCase;

class GroupResourceTest extends TestCase
{
    /** @var array<int, array{request: \Psr\Http\Message\RequestInterface}> */
    private array $history = [];

    private function client(Response ...$responses): MsgHubClient
    {
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($this->history));

        $http = new Client([
            'base_uri' => 'https://msghub.test/api/v1/',
            'headers'  => ['Authorization' => 'Bearer mh_teste', 'Accept' => 'application/json'],
            'handler'  => $stack,
        ]);

        return new MsgHubClient('https://msghub.test', 'mh_teste', httpClient: $http);
    }

    public function test_all_devolve_a_lista_de_grupos(): void
    {
        $grupos = [
            ['jid' => '120363000000000001@g.us', 'name' => 'Ofertas Bauru', 'participants' => 212, 'announce' => true, 'is_community' => false],
            ['jid' => '120363000000000002@g.us', 'name' => 'Ofertas Marília', 'participants' => null, 'announce' => false, 'is_community' => false],
        ];

        $result = $this->client(new Response(200, [], json_encode(['data' => $grupos])))->groups()->all();

        $this->assertSame($grupos, $result);

        $request = $this->history[0]['request'];
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame('https://msghub.test/api/v1/groups', (string) $request->getUri());
        $this->assertSame('Bearer mh_teste', $request->getHeaderLine('Authorization'));
    }

    public function test_all_sem_grupos_devolve_array_vazio(): void
    {
        $this->assertSame([], $this->client(new Response(200, [], '{"data":[]}'))->groups()->all());
    }

    public function test_erro_da_api_vira_msghub_exception(): void
    {
        $client = $this->client(new Response(422, [], '{"message":"No active WhatsApp connection found."}'));

        try {
            $client->groups()->all();
            $this->fail('Esperava MsgHubException');
        } catch (MsgHubException $e) {
            $this->assertSame(422, $e->getStatusCode());
            $this->assertSame('No active WhatsApp connection found.', $e->getMessage());
        }
    }
}
