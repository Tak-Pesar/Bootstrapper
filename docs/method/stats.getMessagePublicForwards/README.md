[Overview](../../README.md) / [Methods](../../methods.md) / [stats](../../methods.md#stats) / getMessagePublicForwards

# stats.getMessagePublicForwards

```tl
stats.getMessagePublicForwards#5f150144 channel:InputChannel msg_id:int offset:string limit:int = stats.PublicForwards;
```

* ID : `#5f150144`
* Schema : API , Layer 233
* Added : [Layer 119](../../layer/119/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stats.getMessagePublicForwards/](https://tl.liveproto.dev/method/stats.getMessagePublicForwards/)
* Telegram docs : [core.telegram.org/method/stats.getMessagePublicForwards](https://core.telegram.org/method/stats.getMessagePublicForwards)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Source channel |
| `msg_id` | `int` | Required | Source message ID |
| `offset` | `string` | Required | Offset for pagination, empty string on first call, then use the next\_offset field of the returned constructor (if present, otherwise no more results are available) |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`stats.PublicForwards`](../../type/stats.PublicForwards/README.md)

Constructors that can be returned : [`stats.publicForwards`](../../constructor/stats.publicForwards/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`stats.getStoryPublicForwards`](../../method/stats.getStoryPublicForwards/README.md) , [`stats.getMessageStats`](../../method/stats.getMessageStats/README.md)

## Layer history

* [Layer 168](../../layer/168/README.md) : Changed
* [Layer 119](../../layer/119/README.md) : Added
