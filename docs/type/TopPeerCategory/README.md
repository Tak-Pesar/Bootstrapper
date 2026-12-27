[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / TopPeerCategory

# TopPeerCategory

Top peer category

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/TopPeerCategory/](https://tl.liveproto.dev/type/TopPeerCategory/)
* Telegram docs : [core.telegram.org/type/TopPeerCategory](https://core.telegram.org/type/TopPeerCategory)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`topPeerCategoryBotsPM`](../../constructor/topPeerCategoryBotsPM/README.md) | `#ab661b5b` | Most used bots |
| [`topPeerCategoryBotsInline`](../../constructor/topPeerCategoryBotsInline/README.md) | `#148677e2` | Most used inline bots |
| [`topPeerCategoryCorrespondents`](../../constructor/topPeerCategoryCorrespondents/README.md) | `#0637b7ed` | Users we've chatted most frequently with |
| [`topPeerCategoryGroups`](../../constructor/topPeerCategoryGroups/README.md) | `#bd17a14a` | Often-opened groups and supergroups |
| [`topPeerCategoryChannels`](../../constructor/topPeerCategoryChannels/README.md) | `#161d9628` | Most frequently visited channels |
| [`topPeerCategoryPhoneCalls`](../../constructor/topPeerCategoryPhoneCalls/README.md) | `#1e76a78c` | Most frequently called users |
| [`topPeerCategoryForwardUsers`](../../constructor/topPeerCategoryForwardUsers/README.md) | `#a8406ca9` | Users to which the users often forwards messages to |
| [`topPeerCategoryForwardChats`](../../constructor/topPeerCategoryForwardChats/README.md) | `#fbeec0f0` | Chats to which the users often forwards messages to |
| [`topPeerCategoryBotsApp`](../../constructor/topPeerCategoryBotsApp/README.md) | `#fd9e7bec` | Most frequently used Main Mini Bot Apps |
| [`topPeerCategoryBotsGuestChat`](../../constructor/topPeerCategoryBotsGuestChat/README.md) | `#6c24f3dd` | Top guest bots , i.e. bots most frequently invoked as guests in chats |

## Signature

```tl
topPeerCategoryBotsPM#ab661b5b = TopPeerCategory;
topPeerCategoryBotsInline#148677e2 = TopPeerCategory;
topPeerCategoryCorrespondents#637b7ed = TopPeerCategory;
topPeerCategoryGroups#bd17a14a = TopPeerCategory;
topPeerCategoryChannels#161d9628 = TopPeerCategory;
topPeerCategoryPhoneCalls#1e76a78c = TopPeerCategory;
topPeerCategoryForwardUsers#a8406ca9 = TopPeerCategory;
topPeerCategoryForwardChats#fbeec0f0 = TopPeerCategory;
topPeerCategoryBotsApp#fd9e7bec = TopPeerCategory;
topPeerCategoryBotsGuestChat#6c24f3dd = TopPeerCategory;
```

## Used by

### Accepted by 1

[`contacts.resetTopPeerRating`](../../method/contacts.resetTopPeerRating/README.md)

### Contained in 1

[`topPeerCategoryPeers`](../../constructor/topPeerCategoryPeers/README.md)

## Layer history

* [Layer 52](../../layer/52/README.md) : Added
