[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / getGroupCall

# phone.getGroupCall

Get info about a group call and its participants

```tl
phone.getGroupCall#41845db call:InputGroupCall limit:int = phone.GroupCall;
```

* ID : `#041845db`
* Schema : API , Layer 233
* Added : [Layer 122](../../layer/122/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.getGroupCall/](https://tl.liveproto.dev/method/phone.getGroupCall/)
* Telegram docs : [core.telegram.org/method/phone.getGroupCall](https://core.telegram.org/method/phone.getGroupCall)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | Group call of any type to fetch |
| `limit` | `int` | Required | Maximum number of participants to return in this call (0 to return a server-defined amount). If the number of returned participants is less than [groupCall](../../constructor/groupCall/README.md).participants\_count, paginate through the remaining participants using [phone.getGroupParticipants](../../method/phone.getGroupParticipants/README.md), passing to offset the [phone.groupCall](../../constructor/phone.groupCall/README.md).participants\_next\_offset returned by this call. This parameter behaves in a different way compared to the limit of [phone.getGroupParticipants](../../method/phone.getGroupParticipants/README.md), see here for more info |

## Result

[`phone.GroupCall`](../../type/phone.GroupCall/README.md)

Constructors that can be returned : [`phone.groupCall`](../../constructor/phone.groupCall/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `GROUPCALL_FORBIDDEN` | The specified group call cannot be used in this context |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |

## Related

[`phone.getGroupCallStars`](../../method/phone.getGroupCallStars/README.md) , [`phone.getGroupCallChainBlocks`](../../method/phone.getGroupCallChainBlocks/README.md) , [`phone.getGroupCallJoinAs`](../../method/phone.getGroupCallJoinAs/README.md) , [`phone.getGroupCallStreamChannels`](../../method/phone.getGroupCallStreamChannels/README.md) , [`phone.getGroupCallStreamRtmpUrl`](../../method/phone.getGroupCallStreamRtmpUrl/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md)

## Layer history

* [Layer 132](../../layer/132/README.md) : Changed
* [Layer 122](../../layer/122/README.md) : Added
