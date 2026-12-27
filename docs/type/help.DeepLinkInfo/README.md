[Overview](../../README.md) / [Types](../../types.md) / [help](../../types.md#help) / DeepLinkInfo

# help.DeepLinkInfo

Contains information about an unsupported deep link

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/help.DeepLinkInfo/](https://tl.liveproto.dev/type/help.DeepLinkInfo/)
* Telegram docs : [core.telegram.org/type/help.DeepLinkInfo](https://core.telegram.org/type/help.DeepLinkInfo)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`help.deepLinkInfoEmpty`](../../constructor/help.deepLinkInfoEmpty/README.md) | `#66afa166` | Deep link info empty |
| [`help.deepLinkInfo`](../../constructor/help.deepLinkInfo/README.md) | `#6a4ee832` | Deep link info, see the here for more details |

## Signature

```tl
help.deepLinkInfoEmpty#66afa166 = help.DeepLinkInfo;
help.deepLinkInfo#6a4ee832 flags:# update_app:flags.0?true message:string entities:flags.1?Vector<MessageEntity> = help.DeepLinkInfo;
```

## Used by

### Returned by 1

[`help.getDeepLinkInfo`](../../method/help.getDeepLinkInfo/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
