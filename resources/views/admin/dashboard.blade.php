@include('admin/includes.sidebar')
@include('admin/includes.header')
{{-- {!! json_encode($data) !!} --}}
<style>
/* path {
  stroke: #fff;
  fill-rule: evenodd;
} */


.tooltip {
  font-size: 14px;
  font-family: Arial, sans-serif;
}
.notes  a, a:visited, a:hover, footer a, a:visited, a:hover {color:#CC3300 !important;}


ul.trial {
	display:inline;
	padding:0;
	margin: 25px 20px;
}

ul.trial li {
	display:inline;
	padding:5px;
	list-style-type:none;
	margin:5px;
	border: 1px solid #E2E2CE;
}

.highlight {
	border: 1px solid #E2E2CE;
	padding:5px;
	margin:10px 25px;
}

footer, header {
	background:#e2e2ce;
	padding:5px;
}

div.offence_form {margin:10px;}

table.summary {
	margin: 20px 10px;
	border: 1px solid #e2e2ce;
}

table.summary th {
	padding: 2px 4px;
	background:#e2e2ce;
}
table.summary td {padding:3px 8px;}
</style>
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <div class="d-flex align-items-center flex-wrap mr-2">
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">{{ __('messages.dashboard') }}</h5>
                <form>
                    {{-- <label><input type="radio" name="mode" value="size"> Size</label>
                    <label><input type="radio" name="mode" value="count" checked> Count</label> --}}
                  </form>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                {{-- <span class="text-muted font-weight-bold mr-4">#XRS-45670</span>
                <a href="#" class="btn btn-light-warning font-weight-bolder btn-sm">Add New</a> --}}
            </div>
        </div>
    </div>
    <div class="d-flex flex-column-fluid">
        <div class="container">

            @can('view_user')
            <div class="row">
                <div class="card card-custom col-sm-12 p-0" style="margin-top: 10px">
                <div class="card-header">
                    <div class="card-title">
                        <span class="card-icon">
                            <i class="flaticon2-delivery-package text-primary"></i>
                        </span>
                        <h3 class="card-label">Main Dashboard </h3>
                    </div>

                </div>
                <div class="card card-custom col-sm-12">
                    {{-- <h3 class="p-3">Main LPG Graph</h3> --}}
                    {{-- <div id="d3body" class="text-center">
                    </div> --}}
                </div>
                </div>
            </div>
            @endcan



        </div>
    </div>
</div>

@include('admin.includes.footer')
{{-- <script src="http://d3js.org/d3.v3.min.js" charset="utf-8"></script> --}}
{{-- <script src="https://cdn.jsdelivr.net/npm/d3@6.3.1/dist/d3.js"></script> --}}

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

<script>
// d3.json("{{url('admin/dashboard/charts')}}").then(data => {
//   const root = d3.hierarchy(data)
//     .sum(d => d.value)
//     .sort((a, b) => b.value - a.value); 

//   const width = document.documentElement.clientWidth; // <svg> 元素的固定宽度
//   const height =document.documentElement.clientHeight; // <svg> 元素的固定高度
//   const svg = d3.create("svg")
//     .attr("viewBox", [-30, -220, (width+100), (height+904)])

//   const container = svg.append('g')
//     .attr('class', 'container')
//     .attr("transform", `translate(${width / 2}, ${(height / 2)+200})`);

//   const tree = d3.partition()
//     .size([2 * Math.PI, root.height + 1])(root); // 旭日图是环形，采用角度坐标 [360, radius]
//   tree.each(d => {
//     d.current = {
//       x0: d.x0,
//       x1: d.x1,
//       y0: d.y0,
//       y1: d.y1
//     };
//   });

//   const radius = width > height ? height / (root.height -0.5) : width / (root.height-0.5);
//   const arc = d3.arc()
//     .startAngle(d => d.x0)
//     .endAngle(d => d.x1)
//     .padAngle(d => Math.min((d.x1 - d.x0) / 2, 0.005))
//     .padRadius(radius)
//     .innerRadius(d => d.y0 * radius)
//     .outerRadius(d => Math.max(d.y0 * radius, d.y1 * radius - 1))

//   function arcVisible(d) {
//     return d.y1 <= 5 && d.y0 >= 1 && d.x1 > d.x0;
//   }
//   function labelVisible(d) {
//     return d.y1 <= 3 && d.y0 >= 1 && (d.y1 - d.y0) * (d.x1 - d.x0) > 0.003;
//   }

//   function labelTransform(d) {
//     const x = (d.x0 + d.x1) / 2 * 180 / Math.PI;
//     const y = (d.y0 + d.y1) / 2 * radius;
//     return `rotate(${x - 90}) translate(${y},0) rotate(${x < 180 ? 0 : 180})`;

//   }

//   const color = d3.scaleOrdinal(d3.quantize(d3.interpolateRainbow, data.children.length + 1));

//   const path = container.append("g")
//     .attr('class', 'path')
//     .selectAll("path")
//     .data(tree.descendants().slice(1))
//     .join("path")
//     .attr("fill", d => { while (d.depth > 1) d = d.parent; return color(d.data.name); }) 
//     .attr("fill-opacity", d => arcVisible(d.current) ? (d.children ? 0.6 : 0.4) : 0) 
//     .attr("d", d => arc(d)) 

//   path.filter(d => d.children)
//     .style("cursor", "pointer")
//     .on("click", clicked);

//   const label = container.append("g")
//     .attr('class', 'label')
//     .attr("text-anchor", "middle")
//     .attr("pointer-events", "none")
//     .style("user-select", "none") 
//     .selectAll("text")
//     .data(tree.descendants().slice(1))
//     .join("text")
//     .attr("dy", "0.25em")
//     .attr("fill-opacity", d => +labelVisible(d)) 
//     .attr("transform", d => labelTransform(d))
//     // .text(d => d.data.name)
//     .text(d => d.data.name)
//     .style("font-size", "14px");
//   function centerArc(node) {
//     const nodes = node.ancestors();
//     let centerRadius = radius / nodes.length; 

//     const arc = d3.arc()
//       .startAngle(0)
//       .endAngle(2 * Math.PI)
//       .innerRadius(d => d.y0 * centerRadius)
//       .outerRadius(d => Math.max(d.y0 * centerRadius, d.y1 * centerRadius)) 

//     return arc
//   }
//   svg.append("defs")
//     .append("filter")
//     .attr('id', "shadow")
//     .append('feDropShadow')
//     .attr('in', 'SourceGraphic')
//     .attr('stdDeviation', '5 5')

//   function centerColor(node) {
//     const nodes = node.ancestors();
//     const color = d3.quantize(d3.interpolate("rgb(255, 255, 255)", "rgb(255, 255, 255)"), nodes.length + 1); 
//     console.log(color);
//     return color
//   }
//   function centerLabelArc(node, d) {
//     const nodes = node.ancestors();
//     let centerRadius = radius / nodes.length; 

//     const path = d3.path();
//     if (d.parent) {
//       path.arc(0, 0, (d.y0 + d.y1) / 2 * centerRadius, -Math.PI, 0)
//     } else {
//       path.moveTo(-centerRadius / 2, 0);
//       path.lineTo(centerRadius / 2, 0)
//     }

//     return path
//   }

//   const center = container.append('g')
//     .attr('class', 'center')

  
//   const centerPath = center.append("g")
//     .attr('class', 'center-path')

//   centerPath.selectAll("path")
//     .data(tree.ancestors(), d => d.data.name)
//     .join("path")
//     .attr("fill", 'rgb(255, 255, 255)')
//     .style("cursor", "pointer")
//     .attr("pointer-events", "all")
//     .attr("d", d => centerArc(tree)(d)) 
//     // .attr('filter', 'url(#shadow)')
//     .on("click", clicked);
//     // var g = svg
//     // .selectAll("g")
//     // .data(path.filter(d => d.data.depth ==4)
//     // )
//     // .enter()
//     // .append("g");
//     // d3.selectAll().data(function(d) { return d.size; })
//     //   d3.selectAll("input").on("change", function change() {
//     //     var value = this.value === "count"
//     //         ? function() { return 1; }
//     //         : function(d) { return (d.size-2); };
//     d3.selectAll("path").size()
//     const centerLabel = center.append("g")
//         .attr('class', 'center-label')
//         .attr("pointer-events", "none")
//         .style("user-select", "none") 

//     centerLabel.selectAll("path")
//         .data(tree.ancestors(), d => d.data) 
//         .join("path")
//         // .style("stroke", "#AAAAAA")
//         .attr("d", d => centerLabelArc(tree, d))
//         .attr('id', d => d.data.name)

//     centerLabel.selectAll('text')
//         .data(tree.ancestors(), d => d.data.name)
//         .join("text")
//         .attr('dy', "0.25em")
//         .attr("text-anchor", "middle")
//         .attr("font-size", 16)
//         .append("textPath")
//         .attr("xlink:href", d => `#${d.data.name}`)
//         .attr("startOffset", "50%")
//         .text(d => d.data.name);

//     function clicked(event, p) {
//     const t = d3.transition().duration(500); // 设置过渡时间
//     tree.each(d => d.target = {
//       x0: Math.max(0, Math.min(1, (d.x0 - p.x0) / (p.x1 - p.x0))) * 2 * Math.PI,
//       x1: Math.max(0, Math.min(1, (d.x1 - p.x0) / (p.x1 - p.x0))) * 2 * Math.PI,
//       y0: Math.max(0, d.y0 - p.depth),
//       y1: Math.max(0, d.y1 - p.depth)
//     });

//     path.transition(t)
//       .tween("changePath", d => {
//         const i = d3.interpolate(d.current, d.target); 
//         return t => d.current = i(t);
//       })
//       .filter(function (d) {
//         return +this.getAttribute("fill-opacity") || arcVisible(d.target);
//       })
//       .attr("fill-opacity", d => arcVisible(d.target) ? (d.children ? 0.6 : 0.4) : 0)
//       .attrTween("d", d => () => arc(d.current));
//     label.filter(function (d) {
//       return +this.getAttribute("fill-opacity") || labelVisible(d.target); 
//     })
//       .transition(t)
//       .attr("fill-opacity", d => +labelVisible(d.target))
//       .attrTween("transform", d => () => labelTransform(d.current));

//     centerPath.selectAll('path')
//       .data(p.ancestors(), d => d.data.name) // 更新绑定的数据
//       .join("path")
//       .attr("fill", (d, i) => {
//         if (!d.parent) {
//           return 'rgb(255, 255, 255)'
//         } else {
//           return centerColor(p)[i]
//         }
//       })
//       .style("cursor", "pointer")
//       .attr("pointer-events", "all")
//       .attr("d", d => centerArc(p)(d))
//       .on("click", clicked)
//       .attr('filter', d => {
//         if(p===d) return
//         // return 'url(#shadow)'
//       })

//     centerLabel.selectAll('path')
//       .data(p.ancestors(), d => d.data.name) 
//       .join("path")
//       .attr('fill', 'none')
//       // .style("stroke", "#AAAAAA")
//       .attr("d", d => centerLabelArc(p, d))
//       .attr('id', d => d.data.name)

//     const text = centerLabel.selectAll('text')
//       .data(p.ancestors(), d => d.data.name) 

//     text.enter()
//       .append('text')
//       .attr('dy', "0.25em")
//       .attr("text-anchor", "middle")
//       .attr("font-size", 16)
//       .append("textPath")
//       .attr("xlink:href", d => `#${d.data.name}`)
//       .attr("startOffset", "50%")
//       .text(d => d.data.name);

//     text.exit().remove();
//   }

//     d3.select("#d3body").append(() => svg.node())

// });

</script>
