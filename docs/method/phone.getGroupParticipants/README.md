[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / getGroupParticipants

# phone.getGroupParticipants

Get group call participants

```tl
phone.getGroupParticipants#c558d8ab call:InputGroupCall ids:Vector<InputPeer> sources:Vector<int> offset:string limit:int = phone.GroupParticipants;
```

* ID : `#c558d8ab`
* Schema : API , Layer 233
* Added : [Layer 122](../../layer/122/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.getGroupParticipants/](https://tl.liveproto.dev/method/phone.getGroupParticipants/)
* Telegram docs : [core.telegram.org/method/phone.getGroupParticipants](https://core.telegram.org/method/phone.getGroupParticipants)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | Group call whose participants should be fetched |
| `ids` | `Vector<`[`InputPeer`](../../type/InputPeer/README.md)`>` | Required | If specified, will fetch group participant info about the specified peers |
| `sources` | `Vector<int>` | Required | If specified, will fetch group participant info about the specified WebRTC source IDs |
| `offset` | `string` | Required | Offset for results, taken from the next\_offset field of [phone.groupParticipants](../../constructor/phone.groupParticipants/README.md) or the participants\_next\_offset field of [phone.groupCall](../../constructor/phone.groupCall/README.md), initially an empty string. Note: if no more results are available, the method call will return an empty next\_offset; thus, avoid providing the next\_offset returned in [phone.groupParticipants](../../constructor/phone.groupParticipants/README.md) if it is empty, to avoid an infinite loop |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`phone.GroupParticipants`](../../type/phone.GroupParticipants/README.md)

Constructors that can be returned : [`phone.groupParticipants`](../../constructor/phone.groupParticipants/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |

## Related

[`phone.editGroupCallParticipant`](../../method/phone.editGroupCallParticipant/README.md) , [`phone.deleteGroupCallParticipantMessages`](../../method/phone.deleteGroupCallParticipantMessages/README.md) , [`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.getGroupCallStars`](../../method/phone.getGroupCallStars/README.md) , [`phone.getGroupCallChainBlocks`](../../method/phone.getGroupCallChainBlocks/README.md) , [`phone.getGroupCallJoinAs`](../../method/phone.getGroupCallJoinAs/README.md) , [`phone.getGroupCallStreamChannels`](../../method/phone.getGroupCallStreamChannels/README.md) , [`phone.getGroupCallStreamRtmpUrl`](../../method/phone.getGroupCallStreamRtmpUrl/README.md)

## Layer history

* [Layer 125](../../layer/125/README.md) : Changed
* [Layer 122](../../layer/122/README.md) : Added
