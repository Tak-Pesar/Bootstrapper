[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / readDiscussion

# messages.readDiscussion

Mark a thread as read

```tl
messages.readDiscussion#f731a9f4 peer:InputPeer msg_id:int read_max_id:int = Bool;
```

* ID : `#f731a9f4`
* Schema : API , Layer 233
* Added : [Layer 119](../../layer/119/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.readDiscussion/](https://tl.liveproto.dev/method/messages.readDiscussion/)
* Telegram docs : [core.telegram.org/method/messages.readDiscussion](https://core.telegram.org/method/messages.readDiscussion)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Group ID |
| `msg_id` | `int` | Required | ID of message that started the thread |
| `read_max_id` | `int` | Required | ID up to which thread messages were read |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getDiscussionMessage`](../../method/messages.getDiscussionMessage/README.md)

## Layer history

* [Layer 119](../../layer/119/README.md) : Added
