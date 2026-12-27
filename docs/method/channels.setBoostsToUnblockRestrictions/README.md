[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / setBoostsToUnblockRestrictions

# channels.setBoostsToUnblockRestrictions

Admins with ban\_users admin rights may allow users that apply a certain number of booosts to the group to bypass slow mode and other supergroup restrictions, see here for more info

```tl
channels.setBoostsToUnblockRestrictions#ad399cee channel:InputChannel boosts:int = Updates;
```

* ID : `#ad399cee`
* Schema : API , Layer 233
* Added : [Layer 174](../../layer/174/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.setBoostsToUnblockRestrictions/](https://tl.liveproto.dev/method/channels.setBoostsToUnblockRestrictions/)
* Telegram docs : [core.telegram.org/method/channels.setBoostsToUnblockRestrictions](https://core.telegram.org/method/channels.setBoostsToUnblockRestrictions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | The supergroup |
| `boosts` | `int` | Required | The number of required boosts (1-8, 0 to disable) |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |

## Layer history

* [Layer 174](../../layer/174/README.md) : Added
