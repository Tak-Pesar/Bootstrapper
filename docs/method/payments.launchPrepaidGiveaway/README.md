[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / launchPrepaidGiveaway

# payments.launchPrepaidGiveaway

Launch a prepaid giveaway

```tl
payments.launchPrepaidGiveaway#5ff58f20 peer:InputPeer giveaway_id:long purpose:InputStorePaymentPurpose = Updates;
```

* ID : `#5ff58f20`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.launchPrepaidGiveaway/](https://tl.liveproto.dev/method/payments.launchPrepaidGiveaway/)
* Telegram docs : [core.telegram.org/method/payments.launchPrepaidGiveaway](https://core.telegram.org/method/payments.launchPrepaidGiveaway)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer where to launch the giveaway |
| `giveaway_id` | `long` | Required | The prepaid giveaway ID |
| `purpose` | [`InputStorePaymentPurpose`](../../type/InputStorePaymentPurpose/README.md) | Required | Giveway parameters |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`payments.getGiveawayInfo`](../../method/payments.getGiveawayInfo/README.md) , [`payments.getStarsGiveawayOptions`](../../method/payments.getStarsGiveawayOptions/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
