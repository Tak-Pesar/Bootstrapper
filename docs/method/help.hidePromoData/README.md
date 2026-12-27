[Overview](../../README.md) / [Methods](../../methods.md) / [help](../../methods.md#help) / hidePromoData

# help.hidePromoData

Hide MTProxy/Public Service Announcement information

```tl
help.hidePromoData#1e251c95 peer:InputPeer = Bool;
```

* ID : `#1e251c95`
* Schema : API , Layer 233
* Added : [Layer 113](../../layer/113/README.md)
* LiveProto TL : [tl.liveproto.dev/method/help.hidePromoData/](https://tl.liveproto.dev/method/help.hidePromoData/)
* Telegram docs : [core.telegram.org/method/help.hidePromoData](https://core.telegram.org/method/help.hidePromoData)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer to hide |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`help.getPromoData`](../../method/help.getPromoData/README.md) , [`help.getPremiumPromo`](../../method/help.getPremiumPromo/README.md)

## Layer history

* [Layer 113](../../layer/113/README.md) : Added
