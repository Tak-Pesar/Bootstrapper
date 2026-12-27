[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / getGroupCallChainBlocks

# phone.getGroupCallChainBlocks

Fetch blocks from a conference call subchain ; handle the returned [updateGroupCallChainBlocks](../../constructor/updateGroupCallChainBlocks/README.md) as specified here

```tl
phone.getGroupCallChainBlocks#ee9f88a6 call:InputGroupCall sub_chain_id:int offset:int limit:int = Updates;
```

* ID : `#ee9f88a6`
* Schema : API , Layer 233
* Added : [Layer 202](../../layer/202/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.getGroupCallChainBlocks/](https://tl.liveproto.dev/method/phone.getGroupCallChainBlocks/)
* Telegram docs : [core.telegram.org/method/phone.getGroupCallChainBlocks](https://core.telegram.org/method/phone.getGroupCallChainBlocks)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | Conference whose subchain blocks should be fetched |
| `sub_chain_id` | `int` | Required | 0 for the main state blockchain, 1 for the call verification subchain |
| `offset` | `int` | Required | Fetch blocks starting from this height; pass -1 to fetch the latest block |
| `limit` | `int` | Required | Maximum number of blocks to return in this call, see pagination, max 100 |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |

## Related

[`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.getGroupCallStars`](../../method/phone.getGroupCallStars/README.md) , [`phone.getGroupCallJoinAs`](../../method/phone.getGroupCallJoinAs/README.md) , [`phone.getGroupCallStreamChannels`](../../method/phone.getGroupCallStreamChannels/README.md) , [`phone.getGroupCallStreamRtmpUrl`](../../method/phone.getGroupCallStreamRtmpUrl/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md)

## Layer history

* [Layer 202](../../layer/202/README.md) : Added
