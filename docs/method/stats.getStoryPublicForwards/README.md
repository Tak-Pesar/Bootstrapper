[Overview](../../README.md) / [Methods](../../methods.md) / [stats](../../methods.md#stats) / getStoryPublicForwards

# stats.getStoryPublicForwards

Obtain forwards of a story as a message to public chats and reposts by public channels

```tl
stats.getStoryPublicForwards#a6437ef6 peer:InputPeer id:int offset:string limit:int = stats.PublicForwards;
```

* ID : `#a6437ef6`
* Schema : API , Layer 233
* Added : [Layer 167](../../layer/167/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stats.getStoryPublicForwards/](https://tl.liveproto.dev/method/stats.getStoryPublicForwards/)
* Telegram docs : [core.telegram.org/method/stats.getStoryPublicForwards](https://core.telegram.org/method/stats.getStoryPublicForwards)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where the story was originally posted |
| `id` | `int` | Required | Story ID |
| `offset` | `string` | Required | Offset for pagination, from [stats.PublicForwards](../../type/stats.PublicForwards/README.md).next\_offset |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`stats.PublicForwards`](../../type/stats.PublicForwards/README.md)

Constructors that can be returned : [`stats.publicForwards`](../../constructor/stats.publicForwards/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`stats.getMessagePublicForwards`](../../method/stats.getMessagePublicForwards/README.md) , [`stats.getStoryStats`](../../method/stats.getStoryStats/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Added
