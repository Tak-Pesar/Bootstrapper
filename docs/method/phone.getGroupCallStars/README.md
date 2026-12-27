[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / getGroupCallStars

# phone.getGroupCallStars

Fetch a live story's total donations and top donors, see paid live story donations

```tl
phone.getGroupCallStars#6f636302 call:InputGroupCall = phone.GroupCallStars;
```

* ID : `#6f636302`
* Schema : API , Layer 233
* Added : [Layer 217](../../layer/217/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.getGroupCallStars/](https://tl.liveproto.dev/method/phone.getGroupCallStars/)
* Telegram docs : [core.telegram.org/method/phone.getGroupCallStars](https://core.telegram.org/method/phone.getGroupCallStars)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | Live story group call |

## Result

[`phone.GroupCallStars`](../../type/phone.GroupCallStars/README.md)

Constructors that can be returned : [`phone.groupCallStars`](../../constructor/phone.groupCallStars/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |

## Related

[`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.getGroupCallChainBlocks`](../../method/phone.getGroupCallChainBlocks/README.md) , [`phone.getGroupCallJoinAs`](../../method/phone.getGroupCallJoinAs/README.md) , [`phone.getGroupCallStreamChannels`](../../method/phone.getGroupCallStreamChannels/README.md) , [`phone.getGroupCallStreamRtmpUrl`](../../method/phone.getGroupCallStreamRtmpUrl/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md)

## Layer history

* [Layer 217](../../layer/217/README.md) : Added
