[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputTonConnectOauthSession

# inputTonConnectOauthSession

```tl
inputTonConnectOauthSession#629f66ce session_id:long challenge_answer:bytes body:bytes proof:WalletOwnershipProof = InputTonConnectOauthSession;
```

* ID : `#629f66ce`
* Schema : API , Layer 233
* Added : [Layer 231](../../layer/231/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputTonConnectOauthSession/](https://tl.liveproto.dev/constructor/inputTonConnectOauthSession/)
* Telegram docs : [core.telegram.org/constructor/inputTonConnectOauthSession](https://core.telegram.org/constructor/inputTonConnectOauthSession)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `session_id` | `long` | Required |  |
| `challenge_answer` | `bytes` | Required |  |
| `body` | `bytes` | Required |  |
| `proof` | [`WalletOwnershipProof`](../../type/WalletOwnershipProof/README.md) | Required |  |

## Type

[`InputTonConnectOauthSession`](../../type/InputTonConnectOauthSession/README.md)

## Related

[`tonConnectSession`](../../constructor/tonConnectSession/README.md) , [`updateWalletTonConnectSession`](../../constructor/updateWalletTonConnectSession/README.md) , [`tonConnectManifest`](../../constructor/tonConnectManifest/README.md) , [`tonConnectRequest`](../../constructor/tonConnectRequest/README.md) , [`inputStickerSetTonGifts`](../../constructor/inputStickerSetTonGifts/README.md) , [`tonConnectNextEventId`](../../constructor/tonConnectNextEventId/README.md) , [`messageActionWalletTonConnectRequest`](../../constructor/messageActionWalletTonConnectRequest/README.md) , [`updateWalletTonConnectPendingDisconnect`](../../constructor/updateWalletTonConnectPendingDisconnect/README.md)

## Layer history

* [Layer 231](../../layer/231/README.md) : Added
