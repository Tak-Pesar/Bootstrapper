[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / paidReactionPrivacyPeer

# paidReactionPrivacyPeer

Send paid reactions as the specified peer, fetched using [channels.getSendAs](../../method/channels.getSendAs/README.md) with the for\_paid\_reactions flag set

```tl
paidReactionPrivacyPeer#dc6cfcf0 peer:InputPeer = PaidReactionPrivacy;
```

* ID : `#dc6cfcf0`
* Schema : API , Layer 233
* Added : [Layer 199](../../layer/199/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/paidReactionPrivacyPeer/](https://tl.liveproto.dev/constructor/paidReactionPrivacyPeer/)
* Telegram docs : [core.telegram.org/constructor/paidReactionPrivacyPeer](https://core.telegram.org/constructor/paidReactionPrivacyPeer)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer to send reactions as |

## Type

[`PaidReactionPrivacy`](../../type/PaidReactionPrivacy/README.md)

Other constructors of this type : [`paidReactionPrivacyDefault`](../../constructor/paidReactionPrivacyDefault/README.md) , [`paidReactionPrivacyAnonymous`](../../constructor/paidReactionPrivacyAnonymous/README.md)

## Related

[`paidReactionPrivacyAnonymous`](../../constructor/paidReactionPrivacyAnonymous/README.md) , [`paidReactionPrivacyDefault`](../../constructor/paidReactionPrivacyDefault/README.md) , [`updatePaidReactionPrivacy`](../../constructor/updatePaidReactionPrivacy/README.md) , [`reactionPaid`](../../constructor/reactionPaid/README.md) , [`messagePeerReaction`](../../constructor/messagePeerReaction/README.md) , [`privacyKeyNoPaidMessages`](../../constructor/privacyKeyNoPaidMessages/README.md) , [`inputPrivacyKeyNoPaidMessages`](../../constructor/inputPrivacyKeyNoPaidMessages/README.md) , [`availableReaction`](../../constructor/availableReaction/README.md)

## Layer history

* [Layer 199](../../layer/199/README.md) : Added
