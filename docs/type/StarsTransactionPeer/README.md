[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / StarsTransactionPeer

# StarsTransactionPeer

Source of an incoming Telegram Star transaction, or its recipient for outgoing Telegram Star transactions

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/StarsTransactionPeer/](https://tl.liveproto.dev/type/StarsTransactionPeer/)
* Telegram docs : [core.telegram.org/type/StarsTransactionPeer](https://core.telegram.org/type/StarsTransactionPeer)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`starsTransactionPeerUnsupported`](../../constructor/starsTransactionPeerUnsupported/README.md) | `#95f2bfe4` | Describes a Telegram Star transaction that cannot be described using the current layer |
| [`starsTransactionPeerAppStore`](../../constructor/starsTransactionPeerAppStore/README.md) | `#b457b375` | Describes a Telegram Star transaction with the App Store, used when purchasing Telegram Stars through the App Store |
| [`starsTransactionPeerPlayMarket`](../../constructor/starsTransactionPeerPlayMarket/README.md) | `#7b560a0b` | Describes a Telegram Star transaction with the Play Store, used when purchasing Telegram Stars through the Play Store |
| [`starsTransactionPeerPremiumBot`](../../constructor/starsTransactionPeerPremiumBot/README.md) | `#250dbaf8` | Describes a Telegram Star transaction made using @PremiumBot (i.e. using the inputInvoiceStars flow described here ) |
| [`starsTransactionPeerFragment`](../../constructor/starsTransactionPeerFragment/README.md) | `#e92fd902` | Describes a Telegram Star transaction with Fragment, used when purchasing Telegram Stars through Fragment |
| [`starsTransactionPeer`](../../constructor/starsTransactionPeer/README.md) | `#d80da15d` | Describes a Telegram Star transaction with another peer |
| [`starsTransactionPeerAds`](../../constructor/starsTransactionPeerAds/README.md) | `#60682812` | Describes a Telegram Star transaction used to pay for Telegram ads as specified here |
| [`starsTransactionPeerAPI`](../../constructor/starsTransactionPeerAPI/README.md) | `#f9677aad` | Describes a Telegram Star transaction used to pay for paid API usage, such as paid bot broadcasts |

## Signature

```tl
starsTransactionPeerUnsupported#95f2bfe4 = StarsTransactionPeer;
starsTransactionPeerAppStore#b457b375 = StarsTransactionPeer;
starsTransactionPeerPlayMarket#7b560a0b = StarsTransactionPeer;
starsTransactionPeerPremiumBot#250dbaf8 = StarsTransactionPeer;
starsTransactionPeerFragment#e92fd902 = StarsTransactionPeer;
starsTransactionPeer#d80da15d peer:Peer = StarsTransactionPeer;
starsTransactionPeerAds#60682812 = StarsTransactionPeer;
starsTransactionPeerAPI#f9677aad = StarsTransactionPeer;
```

## Used by

### Contained in 1

[`starsTransaction`](../../constructor/starsTransaction/README.md)

## Layer history

* [Layer 181](../../layer/181/README.md) : Added
