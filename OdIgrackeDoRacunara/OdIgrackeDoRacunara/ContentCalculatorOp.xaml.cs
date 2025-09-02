using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Windows;
using System.Windows.Controls;
using System.Windows.Data;
using System.Windows.Documents;
using System.Windows.Input;
using System.Windows.Media;
using System.Windows.Media.Imaging;
using System.Windows.Navigation;
using System.Windows.Shapes;

namespace OdIgrackeDoRacunara
{
    /// <summary>
    /// Interaction logic for ContentCalculatorOp.xaml
    /// </summary>
    public partial class ContentCalculatorOp : Page
    {
        public ContentCalculatorOp()
        {
            InitializeComponent();
        }

        public ContentCalculatorOp(string additionalInfo)
        {
            InitializeComponent();

            this.additionalInfo.Text = additionalInfo;

            for (int i = 1; i < infoPanel.Children.Count - 1; i++)
            {
                infoPanel.Children[i].Visibility = System.Windows.Visibility.Collapsed;
            }
        }
    }
}
