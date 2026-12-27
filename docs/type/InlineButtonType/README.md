[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InlineButtonType

# InlineButtonType

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InlineButtonType/](https://tl.liveproto.dev/type/InlineButtonType/)
* Telegram docs : [core.telegram.org/type/InlineButtonType](https://core.telegram.org/type/InlineButtonType)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inlineButtonTypeUrl`](../../constructor/inlineButtonTypeUrl/README.md) | `#eca4f8d4` |  |
| [`inlineButtonTypeUrlAuth`](../../constructor/inlineButtonTypeUrlAuth/README.md) | `#bfd02da2` |  |
| [`inputInlineButtonTypeUrlAuth`](../../constructor/inputInlineButtonTypeUrlAuth/README.md) | `#9961bcb4` |  |
| [`inlineButtonTypeWebView`](../../constructor/inlineButtonTypeWebView/README.md) | `#3bcab5b4` |  |
| [`inlineButtonTypeCallback`](../../constructor/inlineButtonTypeCallback/README.md) | `#2955bc38` |  |
| [`inlineButtonTypeGame`](../../constructor/inlineButtonTypeGame/README.md) | `#5cd3709d` |  |
| [`inlineButtonTypeBuy`](../../constructor/inlineButtonTypeBuy/README.md) | `#48bad7a5` |  |
| [`inlineButtonTypeSwitchInline`](../../constructor/inlineButtonTypeSwitchInline/README.md) | `#93773ff5` |  |
| [`inlineButtonTypeUserProfile`](../../constructor/inlineButtonTypeUserProfile/README.md) | `#3fa33fcf` |  |
| [`inputInlineButtonTypeUserProfile`](../../constructor/inputInlineButtonTypeUserProfile/README.md) | `#53f3ce5a` |  |
| [`inlineButtonTypeCopy`](../../constructor/inlineButtonTypeCopy/README.md) | `#b41d3272` |  |
| [`inlineButtonTypeDisabled`](../../constructor/inlineButtonTypeDisabled/README.md) | `#a438619d` |  |

## Signature

```tl
inlineButtonTypeUrl#eca4f8d4 url:string = InlineButtonType;
inlineButtonTypeUrlAuth#bfd02da2 flags:# fwd_text:flags.0?string url:string button_id:int = InlineButtonType;
inputInlineButtonTypeUrlAuth#9961bcb4 flags:# request_write_access:flags.0?true fwd_text:flags.1?string url:string bot:flags.2?InputUser = InlineButtonType;
inlineButtonTypeWebView#3bcab5b4 url:string = InlineButtonType;
inlineButtonTypeCallback#2955bc38 flags:# requires_password:flags.0?true data:bytes = InlineButtonType;
inlineButtonTypeGame#5cd3709d = InlineButtonType;
inlineButtonTypeBuy#48bad7a5 = InlineButtonType;
inlineButtonTypeSwitchInline#93773ff5 flags:# same_peer:flags.0?true query:string peer_types:flags.1?Vector<InlineQueryPeerType> = InlineButtonType;
inlineButtonTypeUserProfile#3fa33fcf user_id:long = InlineButtonType;
inputInlineButtonTypeUserProfile#53f3ce5a user_id:InputUser = InlineButtonType;
inlineButtonTypeCopy#b41d3272 copy_text:string = InlineButtonType;
inlineButtonTypeDisabled#a438619d = InlineButtonType;
```

## Used by

### Contained in 3

[`keyboardInlineButton`](../../constructor/keyboardInlineButton/README.md) , [`pageButton`](../../constructor/pageButton/README.md) , [`textButton`](../../constructor/textButton/README.md)

## Layer history

* [Layer 229](../../layer/229/README.md) : Added
