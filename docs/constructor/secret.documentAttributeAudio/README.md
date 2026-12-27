[Overview](../../README.md) / [Constructors](../../constructors.md) / [secret](../../constructors.md#secret) / documentAttributeAudio

# secret.documentAttributeAudio

```tl
secret.documentAttributeAudio#9852f9c6 flags:# voice:flags.10?true duration:int title:flags.0?string performer:flags.1?string waveform:flags.2?bytes = secret.DocumentAttribute;
```

* ID : `#9852f9c6`
* Schema : Secret chats , Layer 46
* LiveProto TL : [tl.liveproto.dev/constructor/secret.documentAttributeAudio/](https://tl.liveproto.dev/constructor/secret.documentAttributeAudio/)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `voice` | `true` | Flag `flags.10` |  |
| `duration` | `int` | Required |  |
| `title` | `string` | Optional `flags.0` |  |
| `performer` | `string` | Optional `flags.1` |  |
| `waveform` | `bytes` | Optional `flags.2` |  |

## Type

[`secret.DocumentAttribute`](../../type/secret.DocumentAttribute/README.md)

Other constructors of this type : [`secret.documentAttributeImageSize`](../../constructor/secret.documentAttributeImageSize/README.md) , [`secret.documentAttributeAnimated`](../../constructor/secret.documentAttributeAnimated/README.md) , [`secret.documentAttributeSticker`](../../constructor/secret.documentAttributeSticker/README.md) , [`secret.documentAttributeVideo`](../../constructor/secret.documentAttributeVideo/README.md) , [`secret.documentAttributeFilename`](../../constructor/secret.documentAttributeFilename/README.md)

## Earlier versions

| Layer | Signature |
| --- | --- |
| 45 | `secret.documentAttributeAudio#ded218e0 duration:int title:string performer:string = secret.DocumentAttribute;` |
| 23 | `secret.documentAttributeAudio#51448e5 duration:int = secret.DocumentAttribute;` |

## Related

[`secret.documentAttributeAnimated`](../../constructor/secret.documentAttributeAnimated/README.md) , [`secret.documentAttributeFilename`](../../constructor/secret.documentAttributeFilename/README.md) , [`secret.documentAttributeSticker`](../../constructor/secret.documentAttributeSticker/README.md) , [`secret.documentAttributeVideo`](../../constructor/secret.documentAttributeVideo/README.md) , [`secret.documentAttributeImageSize`](../../constructor/secret.documentAttributeImageSize/README.md) , [`secret.decryptedMessageMediaAudio`](../../constructor/secret.decryptedMessageMediaAudio/README.md) , [`secret.decryptedMessageMediaDocument`](../../constructor/secret.decryptedMessageMediaDocument/README.md) , [`secret.decryptedMessageMediaExternalDocument`](../../constructor/secret.decryptedMessageMediaExternalDocument/README.md)
