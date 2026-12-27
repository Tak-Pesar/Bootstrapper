[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageService

# messageService

Indicates a service message

```tl
messageService#7a800e0a flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true reactions_are_possible:flags.9?true silent:flags.13?true post:flags.14?true legacy:flags.19?true id:int from_id:flags.8?Peer peer_id:Peer saved_peer_id:flags.28?Peer reply_to:flags.3?MessageReplyHeader date:int action:MessageAction reactions:flags.20?MessageReactions ttl_period:flags.25?int = Message;
```

* ID : `#7a800e0a`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageService/](https://tl.liveproto.dev/constructor/messageService/)
* Telegram docs : [core.telegram.org/constructor/messageService](https://core.telegram.org/constructor/messageService)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `out` | `true` | Flag `flags.1` | Whether the message is outgoing |
| `mentioned` | `true` | Flag `flags.4` | Whether we were mentioned in the message |
| `media_unread` | `true` | Flag `flags.5` | Whether the message contains unread media |
| `reactions_are_possible` | `true` | Flag `flags.9` | Whether you can react to this message |
| `silent` | `true` | Flag `flags.13` | Whether the message is silent |
| `post` | `true` | Flag `flags.14` | Whether it's a channel post |
| `legacy` | `true` | Flag `flags.19` | This is a legacy message: it has to be refetched with the new layer |
| `id` | `int` | Required | Message ID |
| `from_id` | [`Peer`](../../type/Peer/README.md) | Optional `flags.8` | ID of the sender of this message |
| `peer_id` | [`Peer`](../../type/Peer/README.md) | Required | Sender of service message |
| `saved_peer_id` | [`Peer`](../../type/Peer/README.md) | Optional `flags.28` | Will only be set for service messages within a monoforum topic : peer will be equal to the ID of the monoforum and the saved\_peer\_id flag will be set to the ID of a topic |
| `reply_to` | [`MessageReplyHeader`](../../type/MessageReplyHeader/README.md) | Optional `flags.3` | Reply (thread) information |
| `date` | `int` | Required | Message date |
| `action` | [`MessageAction`](../../type/MessageAction/README.md) | Required | Event connected with the service message |
| `reactions` | [`MessageReactions`](../../type/MessageReactions/README.md) | Optional `flags.20` | Reactions |
| `ttl_period` | `int` | Optional `flags.25` | Time To Live of the message, once message.date+message.ttl\_period === time(), the message will be deleted on the server, and must be deleted locally as well |

## Type

[`Message`](../../type/Message/README.md)

Other constructors of this type : [`messageEmpty`](../../constructor/messageEmpty/README.md) , [`message`](../../constructor/message/README.md)

## Related

[`encryptedMessageService`](../../constructor/encryptedMessageService/README.md) , [`message`](../../constructor/message/README.md) , [`draftMessage`](../../constructor/draftMessage/README.md) , [`encryptedMessage`](../../constructor/encryptedMessage/README.md) , [`ephemeralMessage`](../../constructor/ephemeralMessage/README.md) , [`messageEmpty`](../../constructor/messageEmpty/README.md) , [`messageRange`](../../constructor/messageRange/README.md) , [`messageReactions`](../../constructor/messageReactions/README.md)

## Layer history

* [Layer 205](../../layer/205/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 124](../../layer/124/README.md) : Changed
* [Layer 119](../../layer/119/README.md) : Changed
* [Layer 100](../../layer/100/README.md) : Changed
* [Layer 53](../../layer/53/README.md) : Changed
* [Layer 49](../../layer/49/README.md) : Changed
* [Layer 48](../../layer/48/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Changed
* [Layer 18](../../layer/18/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
